<?php

namespace App\Repositories;

use App\Models\OtherBankReceipt;
use App\Models\OtherBankReceiptItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\OtherBankReceiptRepositoryInterface;
use App\Models\Transaction;
use App\Models\TransactionDetail;

class OtherBankReceiptRepository implements OtherBankReceiptRepositoryInterface
{
    protected $model;

    public function __construct(OtherBankReceipt $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $otherBankReceipt =  $this->model::with('otherBankReceiptItems','company')->filter(request(['search']))->paginate($row)->appends(request()->query());

        return $otherBankReceipt;
    }

    public function find($id)
    {
        return $this->model->with('otherBankReceiptItems.account','bankAccount','createdBy','approvedBy')->findOrFail($id);
    }

    public function create(array $data)
    {
        $current_year = date('y');
        // check that company has record or not
        $exists = $this->model->where('company_id', Auth::user()->company_id)->exists();
        if ($exists) {
            // Get company's last record 
            $company_last_record = $this->model->where('company_id', Auth::user()->company_id)->latest()->first();

            $get_code = $company_last_record->code;

            $code_number = explode('-',$get_code);

            $newCode = (int) $code_number[2]+1;

            $use_code = str_pad($newCode, 4, '0', STR_PAD_LEFT);

            $code = "BRV-{$current_year}-$use_code";
        }else{
             $code = "BRV-{$current_year}-0001";
        }
        try {
            DB::beginTransaction();
            // Create Purchase Voucher
            $otherBankReceipt = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['chart_of_account_id'],
                'code' => $code,
                'date' =>  $data['date'],
                'cheque_number' => $data['check_no'], 
                'bill_number' => $data['bill_no'],
                'total_amount' => $data['amount'], 
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['other_bank_receipt_items'])) {
                foreach ($data['other_bank_receipt_items'] as $item) {
                    $items[] = [
                        'other_bank_receipt_id' =>  $otherBankReceipt->id,
                        'chart_of_account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                OtherBankReceiptItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'OtherBankReceipt' => $otherBankReceipt
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        // $model->update($data);
        // return $model;
        try {
            DB::beginTransaction();
            // Create Purchase Voucher
            $otherBankReceipt = $model->update([
                'bank_account_id' => $data['chart_of_account_id'],
                'date' =>  $data['date'],
                'cheque_number' => $data['check_no'], 
                'bill_number' => $data['bill_no'],
                'total_amount' => $data['amount'], 
                'description'          => $data['description'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];
            
            if (!empty($data['other_bank_receipt_items'])) {
                OtherBankReceiptItem::where('other_bank_receipt_id', $id)->delete();
                foreach ($data['other_bank_receipt_items'] as $item) {
                    $items[] = [
                        'other_bank_receipt_id' => $id,
                        'chart_of_account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                OtherBankReceiptItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'OtherBankReceifpt' =>  $otherBankReceipt
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    public function updateOtherBankReceiptStatus($id,$status){
        $model = $this->model->findOrFail($id);
        try {
            $bankReceipt = $this->model->where('id', $id)
            ->with(['bankAccount','otherBankReceiptItems'])
            ->first();
           if ($bankReceipt->id == $id && $bankReceipt->status == 'APPROVED') {
                return [
                    'success' => false,
                    'message' => "Other Bank Receipt already approved"
                ];
            }

            $total_debit = collect($bankReceipt->otherBankReceiptItems)->sum('amount');
            $total_credit = $bankReceipt->total_amount;

           
            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }
            DB::beginTransaction();
            // dd($model->status);
            if ($model->status=='PENDING') {
                
                // Update Purchase Requisition Status
                $model->update([
                    'status'       => $status,
                    'approved_by_id' => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                    'updated_at'       => now(),
                ]);
            }

            if ($status=='APPROVED') {
                $transaction = Transaction::create([
                    'company_id' => Auth::user()->company_id,
                    'transactionable_id' => $bankReceipt->id,
                    'transactionable_type' => OtherBankReceipt::class,
                    'created_by_id'    => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                ]);
    
                 // vendor transaction
                 TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $bankReceipt->bankAccount->id,
                    'amount' => $bankReceipt->total_amount,
                    'type' => 'CREDIT',
                    'description' => $bankReceipt->description,
                    'reference' => $bankReceipt->code,
                ]);
                // category transaction
                foreach ($bankReceipt->otherBankReceiptItems as $otherBankReceiptItem) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'chart_of_account_id' => $otherBankReceiptItem->account->id,
                        'amount' => $otherBankReceiptItem->amount,
                        'type' => 'DEBIT',
                        'description' => $bankReceipt->description,
                        'reference' => $bankReceipt->code,
                    ]);
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return $model;
    }
    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
