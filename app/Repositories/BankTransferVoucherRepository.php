<?php

namespace App\Repositories;

use App\Models\Transaction;
use App\Models\PurchaseOrder;
use App\Models\ChartOfAccount;
use App\Models\PurchaseVoucher;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use App\Models\BankTransferVoucher;
use App\Models\PurchaseVoucherItem;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Models\BankTransferVoucherItem;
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
        $status =  request()->get('status', '');
        return $this->model
            ->CompanyFilter()
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })->with('attachment', 'reason')->latest()->paginate($itemsPerPage);
    }
    public function find($id)
    {
        $searchCode = request('code');
        $banktranservoucher = $this->model->with(
            [
                'bankTransferVoucherItems.chartOfAccount',
                'attachment'
            ]
        )
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->orWhere('code', $searchCode);
            })
            ->first();

        if (!$banktranservoucher) {
            return [
                'success' => false,
                'message' => 'Bank Transfer voucher not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $banktranservoucher
        ];
    }

    public function create(array $data)
    {
        $current_year = date('y');
        // Generate Voucher Code
        $code = generateCode('bank_transfer_vouchers', 'BTV');
        try {
            DB::beginTransaction();

            // Create Purchase Voucher
            $bankTransferVoucher = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'purchase_requisition_id' => $data['purchase_requisition_id'],
                'code' => $code['code'],
                'number' => $code['number'],
                'date' => formatDateYmd($data['date']),
                'cheque_number'          => $data['cheque_number'],
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);



            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'payments/customer-transfer-vouchers');

                $bankTransferVoucher->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            // Prepare Purchase Voucher Items for Bulk Insert
            if (!empty($data['accounts'])) {
                foreach ($data['accounts'] as $item) {
                    $bankTransferVoucherItem = BankTransferVoucherItem::create([
                        'bank_transfer_voucher_id' => $bankTransferVoucher->id,
                        'chart_of_account_id'         => $item['account_id'],
                        'amount'             => $item['debit_amount'] ?? $item['credit_amount'],
                        'type'               => ($item['debit_amount'] ? 'DEBIT' : 'CREDIT'),
                        'created_by_id'      => Auth::id(),
                        'updated_by_id'      => Auth::id(),
                    ]);

                    $bankTransferVoucherItem->chequable()->create([
                        'company_id' => Auth::user()->company_id,
                        'bank_account_id' => $item['account_id'],
                        'cheque_number' => $data['cheque_number'],
                        'cheque_amount' => $item['debit_amount'] ?? $item['credit_amount'],
                        'type' => ($item['debit_amount'] ? 'DEBIT' : 'CREDIT'),
                        'chequable_date' => formatDateYmd($data['date']),
                        'created_by_id' => Auth::id(),
                        'updated_by_id' => Auth::id(),
                    ]);
                }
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

            $bankTransferVoucher = $this->model->where('id', $id)->with(['bankTransferVoucherItems'])->first();

            $total_debit = (float) collect($bankTransferVoucher->bankTransferVoucherItems)
                ->where('type', 'DEBIT')
                ->sum('amount');

            $total_credit = (float) collect($bankTransferVoucher->bankTransferVoucherItems)
                ->where('type', 'CREDIT')
                ->sum('amount');


            if ($total_debit != $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }
            DB::beginTransaction();

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $bankTransferVoucher->id,
                'transactionable_type' => bankTransferVoucher::class,
                'date' => $bankTransferVoucher->date,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // items transaction
            foreach ($bankTransferVoucher->bankTransferVoucherItems as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $item->chart_of_account_id,
                    'amount' => $item->amount,
                    'type' => $item->type,
                    'description' => $bankTransferVoucher->description,
                    'reference' => $bankTransferVoucher->code,
                ]);
            }

            $bankTransferVoucher->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            DB::commit();
            return [
                'success' => true,
                'bankTransfer' => $bankTransferVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $bankTransferVoucher = $this->model->findOrFail($id);
        if( !$bankTransferVoucher) {
            return [
                'success' => false,
                'message' => 'Bank Transfer Vocuher not found.'
            ];
        }
        if ($bankTransferVoucher->status == 'POSTED') {
            return [
                'success' => false,
                'message' => "Bank Transfer Vocuher already approved, cannot be updated."
            ];
        }
        try {
            DB::beginTransaction();

            // Update Purchase Voucher
            $bankTransferVoucher->update([
                'purchase_requisition_id' => $data['purchase_requisition_id'],
                'date' => formatDateYmd($data['date']),
                'cheque_number'          => $data['cheque_number'],
                'description'          => $data['description'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'payments/customer-transfer-vouchers');

                // Check if attachment exists
                if ($bankTransferVoucher->attachment) {
                    // update existing attachment
                    $bankTransferVoucher->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $bankTransferVoucher->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            // Prepare Purchase Voucher Items for Bulk Insert
            if (!empty($data['accounts'])) {

                $items = BankTransferVoucherItem::where('bank_transfer_voucher_id', $id)->get();

                foreach ($items as $item) {
                    $item->chequable()->forceDelete();
                    $item->forceDelete();
                }

                foreach ($data['accounts'] as $item) {
                    $bankTransferVoucherItem = BankTransferVoucherItem::create([
                        'bank_transfer_voucher_id' => $bankTransferVoucher->id,
                        'chart_of_account_id'         => $item['account_id'],
                        'amount'             => $item['debit_amount'] ?? $item['credit_amount'],
                        'type'               => ($item['debit_amount'] ? 'DEBIT' : 'CREDIT'),
                        'created_by_id'      => Auth::id(),
                        'updated_by_id'      => Auth::id(),
                    ]);

                    $bankTransferVoucherItem->chequable()->create([
                        'company_id' => Auth::user()->company_id,
                        'bank_account_id' => $item['account_id'],
                        'cheque_number' => $data['cheque_number'],
                        'cheque_amount' => $item['debit_amount'] ?? $item['credit_amount'],
                        'type' => ($item['debit_amount'] ? 'DEBIT' : 'CREDIT'),
                        'chequable_date' => formatDateYmd($data['date']),
                        'created_by_id' => Auth::id(),
                        'updated_by_id' => Auth::id(),
                    ]);
                }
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

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }

    public function getBankTransferVouchers()
    {
        $bankTransferVouchers = $this->model->CompanyFilter()->where('status', 'POSTED')->get();
        if (!$bankTransferVouchers) {
            return [
                'success' => false,
                'message' => 'Bank Transfer Vouchers not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $bankTransferVouchers,
        ];
    }
}
