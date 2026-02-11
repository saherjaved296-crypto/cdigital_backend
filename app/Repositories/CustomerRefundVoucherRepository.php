<?php

namespace App\Repositories;

use App\Models\CustomerBankReceipt;
use App\Models\CustomerCreditNote;
use App\Models\CustomerRefundVoucher;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Repositories\Interfaces\CustomerRefundVoucherRepositoryInterface;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerRefundVoucherRepository implements CustomerRefundVoucherRepositoryInterface
{
    protected $model;

    public function __construct(CustomerRefundVoucher $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        return $this->model
            ->CompanyFilter()
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })->with('attachment', 'reason')->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        $searchCode = request('code');
        $customerRefundVoucher = $this->model->with([
            'customer.chartOfAccount',
            'bankAccount',
            'chequable',
            'attachment',
            'createdBy',
            'approvedBy',
        ])
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->orWhere('code', $searchCode);
            })
            ->first();

        if (! $customerRefundVoucher) {
            return [
                'success' => false,
                'message' => 'Customer Refund Voucher not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $customerRefundVoucher,
        ];

    }

    public function create(array $data)
    {
        $response_code = generateCode('customer_refund_vouchers', 'CRF');
        $customerCreditNote = CustomerCreditNote::where('id', $data['customer_credit_note_id'])->first();

        if (! $customerCreditNote) {
            return [

                'success' => false,
                'message' => 'Customer Credit Note not found.',
            ];
        }
        try {
            DB::beginTransaction();
            // Create Customer Refund Voucher
            $customerRefundVoucher = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'customer_id' => $data['customer_id'],
                'bank_account_id' => $data['bank_account_id'],
                'customer_credit_note_id' => $data['customer_credit_note_id'],
                'code' => $response_code['code'],
                'number' => $response_code['number'],
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'amount' => $data['cheque_amount'],
                'description' => $data['description'],
                'created_by_id' => Auth::id(),
                'created_at' => now(),
            ]);

            $customerRefundVoucher->chequable()->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['cheque_amount'],
                'type' => 'CREDIT',
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'sales/customer-refund-vouchers');

                $customerRefundVoucher->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            $customerCreditNote->update([
                'paid_amount' => $data['cheque_amount'] + $customerCreditNote->paid_amount,
                'updated_by_id' => Auth::id(),
                'updated_at' => now(),
            ]);

            DB::commit();

            return [
                'success' => true,
                'customerRefundVoucher' => $customerRefundVoucher,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $customerRefundVoucher = $this->model->findOrFail($id);
        $customerCreditNote = CustomerCreditNote::where('id', $data['customer_credit_note_id'])->first();
        if (! $customerCreditNote) {
            return [

                'success' => false,
                'message' => 'Customer Credit Note not found.',
            ];
        }
        try {
            DB::beginTransaction();

            $existing_amount = $customerCreditNote->paid_amount - $customerRefundVoucher->amount;

            $customerCreditNote->update([
                'paid_amount' => $data['cheque_amount'] + $existing_amount,
                'updated_by_id' => Auth::id(),
                'updated_at' => now(),
            ]);

            // Update Customer Refund Voucher
            $customerRefundVoucher->update([
                'bank_account_id' => $data['bank_account_id'],
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'amount' => $data['cheque_amount'],
                'description' => $data['description'],
                'updated_by_id' => Auth::id(),
                'updated_at' => now(),
            ]);

            $customerRefundVoucher->chequable()->update([
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['cheque_amount'],
                'type' => 'CREDIT',
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'updated_by_id' => Auth::id(),
            ]);

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'sales/customer-refund-vouchers');

                // Check if attachment exists
                if ($customerRefundVoucher->attachment) {
                    // update existing attachment
                    $customerRefundVoucher->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $customerRefundVoucher->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            DB::commit();

            return [
                'success' => true,
                'customerRefundVoucher' => $customerRefundVoucher,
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

    public function getCustomerBankReceipts($id)
    {
        return CustomerBankReceipt::where('customer_id', $id)->get();
    }

    public function postCustomerRefundVoucher($id)
    {
        $customerRefundVoucher = $this->model->with('customer')->findOrFail($id);

        try {

            DB::beginTransaction();

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $customerRefundVoucher->id,
                'transactionable_type' => CustomerRefundVoucher::class,
                'date' => $customerRefundVoucher->date,
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            // customer transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $customerRefundVoucher->customer->chart_of_account_id,
                'amount' => $customerRefundVoucher->amount,
                'type' => 'DEBIT',
                'description' => $customerRefundVoucher->description,
                'reference' => $customerRefundVoucher->code,
            ]);

            // bank transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $customerRefundVoucher->bank_account_id,
                'amount' => $customerRefundVoucher->amount,
                'type' => 'CREDIT',
                'description' => $customerRefundVoucher->description,
                'reference' => $customerRefundVoucher->code,
            ]);

            $customerRefundVoucher->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            DB::commit();

            return [
                'success' => true,
                'customerRefundVoucher' => $customerRefundVoucher,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getCustomerRefundVouchers()
    {
        $customerRefundVouchers = $this->model->CompanyFilter()->where('status', 'POSTED')->get();
        if (! $customerRefundVouchers) {
            return [
                'success' => false,
                'message' => 'Customer Refund Voucher not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $customerRefundVouchers,
        ];
    }

    public function getCustomerRefundVoucherJournal(?array $data)
    {
        $filters = collect($data);

        $customerRefundVouchers = Transaction::where(function ($query) use ($filters) {
            $query->filterByDate($filters, 'date');
            $query->where('transactionable_type', CustomerRefundVoucher::class);

        })->with([
            'transactionable',
            'transaction_detail.chartOfAccount',
        ])->get();

        if (! $customerRefundVouchers) {
            return [
                'success' => false,
                'message' => 'Customer Refund Voucher not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $customerRefundVouchers,
        ];
    }
}
