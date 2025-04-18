<?php

namespace App\Repositories;

use App\Models\Transaction;
use App\Models\CustomerAndVendor;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerBankReceipt;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomerRefundVoucher;
use App\Repositories\Interfaces\CustomerRefundVoucherRepositoryInterface;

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
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with([
            'customerAccount.customerAndVendors',
            'bankAccount',
            'createdBy',
            'approvedBy'
            ])->findOrFail($id);
    }

    public function create(array $data)
    {
        $current_year = date('y');
        $code = generateVoucherCode('customer_refund_vouchers', 'code', 12, 'CRV-', $current_year);
        $customer = CustomerAndVendor::where('id', $data['customer_id'])->with('chartOfAccount')->first();
        try {
            DB::beginTransaction();

            // Create Customer Refund Voucher
            $customerRefundVoucher = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'customer_account_id' => $customer->chartOfAccount->id,
                'bank_account_id' => $data['bank_account_id'],
                'customer_bank_receipt_id' => $data['customer_bank_receipt_id'],
                'code' => $code,
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'total_amount' => $data['total_amount'],
                'adjusted_amount' => $data['adjusted_amount'],
                'cheque_amount' => $data['cheque_amount'],
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'created_at'       => now(),
            ]);

            DB::commit();
            return [
                'success' => true,
                'customerRefundVoucher' => $customerRefundVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $customer = CustomerAndVendor::where('id', $data['customer_id'])->first();

        try {
            DB::beginTransaction();

            // Update Customer Refund Voucher
            $customerRefundVoucher = $model->update([
                'customer_account_id' => $customer->chartOfAccount->id,
                'bank_account_id' => $data['bank_account_id'],
                'customer_bank_receipt_id' => $data['customer_bank_receipt_id'],
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'total_amount' => $data['total_amount'],
                'adjusted_amount' => $data['adjusted_amount'],
                'cheque_amount' => $data['cheque_amount'],
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            DB::commit();
            return [
                'success' => true,
                'customerRefundVoucher' => $customerRefundVoucher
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
        $customerRefundVoucher = $this->model->with('customerAccount')->findOrFail($id);

        try {

            DB::beginTransaction();

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $customerRefundVoucher->id,
                'transactionable_type' => CustomerRefundVoucher::class,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // customer transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $customerRefundVoucher->customerAccount->id,
                'amount' => $customerRefundVoucher->cheque_amount,
                'type' => 'DEBIT',
                'description' => $customerRefundVoucher->description,
                'reference' => $customerRefundVoucher->code,
            ]);
            
            // bank transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $customerRefundVoucher->bank_account_id,
                'amount' => $customerRefundVoucher->cheque_amount,
                'type' => 'CREDIT',
                'description' => $customerRefundVoucher->description,
                'reference' => $customerRefundVoucher->code,
            ]);
            
            $customerRefundVoucher->update([
                'status' => 'APPROVED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            DB::commit();
            return [
                'success' => true,
                'customerRefundVoucher' => $customerRefundVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
