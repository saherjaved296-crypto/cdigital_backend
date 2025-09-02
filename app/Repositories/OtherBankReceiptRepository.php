<?php

namespace App\Repositories;

use App\Models\Transaction;
use App\Models\OtherBankReceipt;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use App\Models\OtherBankReceiptItem;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\OtherBankReceiptRepositoryInterface;

class OtherBankReceiptRepository implements OtherBankReceiptRepositoryInterface
{
    protected $model;

    public function __construct(OtherBankReceipt $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        $status =  request()->get('status', '');
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $otherBankReceipt =  $this->model::CompanyFilter()->with('otherBankReceiptItems','company', 'attachment','reason')->filter(request(['search']))
         ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
         })
        ->latest()->paginate($row)->appends(request()->query());

        return $otherBankReceipt;
    }

     public function find($id)
    {
        $searchCode = request('code');
        $otherBankReceipt = $this->model->with('otherBankReceiptItems.account','bankAccount','createdBy','approvedBy', 'attachment')
        ->when(is_numeric($id), function ($query) use ($id) {
            $query->where('id', $id);
        })
        ->when($searchCode, function ($query) use ($searchCode) {
            $query->orWhere('code', $searchCode);
        })
        ->first();

        if(!$otherBankReceipt){
            return [
            'success' => false,
            'message' => 'Other Bank Receipt not found.'
            ];
        }
        return [
                'success' => true,
                'data' => $otherBankReceipt
        ];
        
    }
    public function create(array $data)
    {
        $code_response = generateCode('other_bank_receipts', 'OBRV');
        try {
            DB::beginTransaction();
            // Create Purchase Voucher
            $otherBankReceipt = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['bank_account_id'],
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' =>  formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'], 
                'bill_number' => $data['bill_number'],
                'bill_date' => formatDateYmd($data['bill_date']),
                'amount' => $data['amount'], 
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            $otherBankReceipt->chequable()->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['amount'],
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'type' => 'DEBIT',
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'sales/other-bank-reciepts');

              $otherBankReceipt->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['other_accounts'])) {
                foreach ($data['other_accounts'] as $other_accoun) {
                    $items[] = [
                        'other_bank_receipt_id' =>  $otherBankReceipt->id,
                        'chart_of_account_id' => $other_accoun['account_id'],
                        'amount'                => $other_accoun['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                OtherBankReceiptItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'data' => $otherBankReceipt
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        if( !$model) {
            return [
                'success' => false,
                'message' => 'Purchase Requisition not found.'
            ];
        }
        if ($model->status == 'POSTED') {
            return [
                'success' => false,
                'message' => "Other Bank Receipt already POSTED, cannot be updated."
            ];
        }
        
        try {
            DB::beginTransaction();
            // Create Purchase Voucher
            $model->update([
                'bank_account_id' => $data['bank_account_id'],
                'date' =>  formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'], 
                'bill_number' => $data['bill_number'],
                'bill_date' => formatDateYmd($data['bill_date']),
                'amount' => $data['amount'], 
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'description'          => $data['description'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            $model->chequable()->update([
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['amount'],
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'updated_by_id' => Auth::id(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'sales/other-bank-reciepts');

              // Check if attachment exists
                if ($model->attachment) {
                    // update existing attachment
                    $model->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $model->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];
            
            if (!empty($data['other_accounts'])) {
                OtherBankReceiptItem::where('other_bank_receipt_id', $id)->delete();
                foreach ($data['other_accounts'] as $item) {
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
                'OtherBankReceifpt' =>  $model
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    public function updateOtherBankReceiptStatus($id,$status){
        
        // return [
        //             'success' => false,
        //             'message' => $model
        //         ];
        // return $model;
        try {
            
            $otherBankRecepit = $this->model->where('id', $id)
            ->with(['bankAccount','otherBankReceiptItems'])
            ->first();
           if ($otherBankRecepit->id == $id && $otherBankRecepit->status == 'POSTED') {
                return [
                    'success' => false,
                    'message' => "Other Bank Receipt already approved"
                ];
            }

            $total_debit = collect($otherBankRecepit->otherBankReceiptItems)->sum('amount');
            $total_credit = $otherBankRecepit->amount;

           
            if ($total_debit != $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }
            DB::beginTransaction();
            // dd($model->status);
                
                // Update Purchase Requisition Status
                $otherBankRecepit->update([
                    'status'       => $status,
                    'approved_by_id' => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                    'updated_at'       => now(),
                ]);

                $transaction = Transaction::create([
                    'company_id' => Auth::user()->company_id,
                    'transactionable_id' => $otherBankRecepit->id,
                    'transactionable_type' => OtherBankReceipt::class,
                    'date' => $otherBankRecepit->date,
                    'created_by_id'    => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                ]);
    
                 // vendor transaction
                 TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $otherBankRecepit->bank_account_id,
                    'amount' => $otherBankRecepit->amount,
                    'type' => 'CREDIT',
                    'description' => $otherBankRecepit->description,
                    'reference' => $otherBankRecepit->code,
                ]);
                // category transaction
                foreach ($otherBankRecepit->otherBankReceiptItems as $otherBankReceiptItem) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'chart_of_account_id' => $otherBankReceiptItem->account->id,
                        'amount' => $otherBankReceiptItem->amount,
                        'type' => 'DEBIT',
                        'description' => $otherBankRecepit->description,
                        'reference' => $otherBankRecepit->code,
                    ]);
                }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return [
                    'success' => true,
                    'otherBankRecepit' => $otherBankRecepit
                ];

    }
    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }

    public function getOtherBankReceipts(){
        $otherBankPaymentsReceipts = $this->model
        ->CompanyFilter()
         ->when(request()->boolean('is_posted'), function ($query) {
                $query->where('status','POSTED');
        })
        ->get();
        if(!$otherBankPaymentsReceipts){
            return [
            'success' => false,
            'message' => 'Other Bank Payments Receipts not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $otherBankPaymentsReceipts,
        ];
    }
}
