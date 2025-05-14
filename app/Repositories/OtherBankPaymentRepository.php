<?php

namespace App\Repositories;

use App\Models\OtherBankPayment;
use App\Models\OtherBankPaymentItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Repositories\Interfaces\OtherBankPaymentRepositoryInterface;

class OtherBankPaymentRepository implements OtherBankPaymentRepositoryInterface
{
    protected $model;

    public function __construct(OtherBankPayment $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        // return $this->model->all();

        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $otherBankPayment =  $this->model::with('other_bank_payment_items','company')->filter(request(['search']))->paginate($row)->appends(request()->query());

        return $otherBankPayment;
    }

    public function find($id)
    {
        return $this->model->with('bank_payment_items.account','bank_account','createdBy','approved_by')->findOrFail($id);
    }

    public function create(array $data)
    {
        // return $data;
        $code_response = generateCode('other_bank_payments','OBPV');

        // return $code_response;
        try {
            DB::beginTransaction();
            // Create Purchase Voucher
            $bankPayment = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'purchase_requisition_id' => $data['purchase_requisition_id'],
                'bank_account_id' => $data['bank_account_id'],
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' =>  $data['date'],
                'cheque_number' => $data['cheque_number'], 
                'total_amount' => $data['amount'], 
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['other_accounts'])) {
                foreach ($data['other_accounts'] as $item) {
                    $items[] = [
                        'other_bank_payment_id' =>  $bankPayment->id,
                        'account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                OtherBankPaymentItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'OtherBankPayment' => $bankPayment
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
            $bankPayment = $model->update([
                'bank_account_id' => $data['chart_of_account_id'],
                'date' =>  formatDateYmd($data['date']),
                'cheque_number' => $data['check_no'], 
                'total_amount' => $data['amount'], 
                'outstanding_amount' => $data['amount'], 
                'description'          => $data['description'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];
            
            if (!empty($data['bank_payment_items'])) {
                OtherBankPaymentItem::where('bank_payment_id', $id)->delete();
                foreach ($data['bank_payment_items'] as $item) {
                    $items[] = [
                        'other_bank_payment_id' =>  $id,
                        'account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                OtherBankPaymentItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'OtherBankPayment' => $bankPayment
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    public function updateOtherBankPaymentStatus($id,$status){
        $model = $this->model->findOrFail($id);
        try {
            $bankPayment = $this->model->where('id', $id)
            ->with(['bank_account','bank_payment_items'])
            ->first();
           if ($bankPayment->id == $id && $bankPayment->status == 'APPROVED') {
                return [
                    'success' => false,
                    'message' => "Other Bank Payment already approved"
                ];
           }

            $total_debit = collect($bankPayment->bank_payment_items)->sum('amount');
            $total_credit = $bankPayment->total_amount;

           
            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }
            DB::beginTransaction();
           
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
                    'transactionable_id' => $bankPayment->id,
                    'transactionable_type' => OtherBankPayment::class,
                    'created_by_id'    => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                ]);
    
                 // vendor transaction
                 TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $bankPayment->bank_account->id,
                    'amount' => $bankPayment->total_amount,
                    'type' => 'CREDIT',
                    'description' => $bankPayment->description,
                    'reference' => $bankPayment->code,
                ]);
                // category transaction
                foreach ($bankPayment->bank_payment_items as $otherBankPaymentItem) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'chart_of_account_id' => $otherBankPaymentItem->account->id,
                        'amount' => $otherBankPaymentItem->amount,
                        'type' => 'DEBIT',
                        'description' => $bankPayment->description,
                        'reference' => $bankPayment->code,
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
