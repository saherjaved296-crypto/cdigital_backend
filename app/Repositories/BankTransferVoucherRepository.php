<?php

namespace App\Repositories;

use App\Models\Transaction;
use App\Models\PurchaseOrder;
use App\Models\ChartOfAccount;
use App\Models\PurchaseVoucher;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use App\Models\BankTransferVoucher;
use App\Models\BankTransferVoucherItem;
use App\Models\PurchaseVoucherItem;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\BankTransferVoucherRepositoryInterface;

class BankTransferVoucherRepository implements BankTransferVoucherRepositoryInterface
{
    protected $model;

    public function __construct(BankTransferVoucher $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        // return ($search);
        return $this->model
        ->when($search, function ($query) use ($search) {
            $query->where('code', 'LIKE', "%{$search}%");
        })->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with(
            [
                'bankTransferVoucherItems.chartOfAccount'
            ])->findOrFail($id);
    }

    public function create(array $data)
    {
        $current_year = date('y');

            // Generate Voucher Code
            $code = generateVoucherCode('bank_transfer_vouchers', 'code', 11, 'PV-', $current_year);


            // Check if the bank transfer voucher already exists
            $total_debit = number_format(collect($data['account_info'])->sum('amount'),2,'.','');
            $total_credit = number_format(collect($data['bank_to'])->sum('amount'),2,'.','');
            

            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }
        
        try {
            DB::beginTransaction();

            // Create Purchase Voucher
            $bankTransferVoucher = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'code' => $code,
                'date' => formatDateYmd($data['date']),
                'cheque_no' => $data['cheque_no'],
                'total_amount' => $data['total_amount'],
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['account_info']) && !empty($data['bank_to'])) {
                foreach ($data['account_info'] as $item) {
                    $items[] = [
                        'bank_transfer_voucher_id' => $bankTransferVoucher->id,
                        'chart_of_account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'type'=>'TRANSFER_FROM',
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
                foreach ($data['bank_to'] as $item) {
                    $items[] = [
                        'bank_transfer_voucher_id' => $bankTransferVoucher->id,
                        'chart_of_account_id' => $item['account_id'],
                        'amount' => $item['amount'],
                        'type'=>'TRANSFER_TO',
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                BankTransferVoucherItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'bankTransferVoucher' => $bankTransferVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function postBankTransferVoucher($id)
    {
        try {

            $bank_transfer_voucher = $this->model->where('id', $id)
            ->with(['bankTransferVoucherItems'])
            ->first();

            DB::beginTransaction();

            if ($bank_transfer_voucher->id == $id && $bank_transfer_voucher->status == 'APPROVED') {
                return [
                    'success' => false,
                    'message' => "Bank Transfer Voucher already posted"
                ];
            }

            $total_credit = number_format(collect($bank_transfer_voucher->bankTransferVoucherItems)->where('type','TRANSFER_FROM')->sum('amount'),2,'.','');
            $total_debit = number_format(collect($bank_transfer_voucher->bankTransferVoucherItems)->where('type','TRANSFER_TO')->sum('amount'),2,'.','');
            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    
                    'message' => "Debit amount and Credit amount must be equal.".$total_debit.$total_credit
                ];
            }
            
            $bank_transfer_voucher->update([
                'status' => 'APPROVED',
                'approved_by_id'=> Auth::id(),
                'approved_at' => now(),
            ]);

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $bank_transfer_voucher->id,
                'transactionable_type' => BankTransferVoucher::class,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            


            // category transaction
            foreach ($bank_transfer_voucher->bankTransferVoucherItems as $item) {
                // transfer freom =>credit
                if($item->type == 'TRANSFER_FROM'){
                    $item_has_amount = ItemhasAmount($item,'DEBIT');
                    
                    if($item_has_amount['success'] == false){
                        return [
                            'success'=>$item_has_amount['success'],
                           'message'=> $item_has_amount['message'],
                        ];
                    }
                }
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'chart_of_account_id' => $item->chart_of_account_id,
                        'amount' => $item->amount,
                        'type'=> $item->type === 'TRANSFER_FROM' ? 'CREDIT' : 'DEBIT',
                        'description' => $bank_transfer_voucher->description,
                        'reference' => $bank_transfer_voucher->code,
                    ]);
            }

            
            DB::commit();
            return [
                'success' => true,
                'bankTransfer' => $bank_transfer_voucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {

        $total_debit = number_format(collect($data['account_info'])->sum('amount'),2,'.','');
            $total_credit = number_format(collect($data['bank_to'])->sum('amount'),2,'.','');
            

            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }

        try {
            $model = $this->model->findOrFail($id);
            DB::beginTransaction();

            // Update Purchase Voucher
            $purchaseVoucher = $model->update([
               'company_id' => Auth::user()->company_id,
                'date' => formatDateYmd($data['date']),
                'cheque_no' => $data['cheque_no'],
                'total_amount' => $data['total_amount'],
                'description'          => $data['description'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['account_info']) && !empty($data['bank_to'])) {
                BankTransferVoucherItem::where('bank_transfer_voucher_id', $id)->delete();
                foreach ($data['account_info'] as $item) {
                    $items[] = [
                        'bank_transfer_voucher_id' => $id,
                        'chart_of_account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'type'=>'TRANSFER_FROM',
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
                foreach ($data['bank_to'] as $item) {
                    $items[] = [
                        'bank_transfer_voucher_id' => $id,
                        'chart_of_account_id' => $item['account_id'],
                        'amount' => $item['amount'],
                        'type'=>'TRANSFER_TO',
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                BankTransferVoucherItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'purchaseVoucher' => $purchaseVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
