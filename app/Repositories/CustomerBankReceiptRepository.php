<?php

namespace App\Repositories;

use App\Models\Transaction;
use App\Models\AccountCategory;
use App\Models\CustomerAndVendor;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerBankReceipt;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomerBankReceiptItem;
use App\Models\CustomerBankReceiptTax;
use App\Repositories\Interfaces\CustomerBankReceiptRepositoryInterface;

class CustomerBankReceiptRepository implements CustomerBankReceiptRepositoryInterface
{
    protected $model;

    public function __construct(CustomerBankReceipt $model)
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
            'customerBankReceiptItems.sale',
            'customerBankReceiptTaxes.taxAccount.accountCategories',
            'createdBy',
            'approvedBy'
            ])->findOrFail($id);
    }

    public function create(array $data)
    {
        $current_year = date('y');
        $code = generateVoucherCode('customer_bank_receipts', 'code', 10, 'CBRV-', $current_year);

        try {
            DB::beginTransaction();

            // Create Customer Bank Receipt
            $customerBankReceipt = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'customer_id' => $data['customer_id'],
                'bank_account_id' => $data['bank_account_id'],
                'code' => $code,
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'total_amount' => $data['total_amount'],
                'received_amount' => $data['received_amount'],
                'description'          => $data['description'],
                'on_account' => $data['on_account'],
                'created_by_id'    => Auth::id(),
                'created_at'       => now(),
            ]);

            // Prepare Customer Bank Receipt Items for Bulk Insert
            $items = [];
            if (!empty($data['customer_bank_receipt_items'])){
                foreach ($data['customer_bank_receipt_items'] as $item) {
                    $items[] = [
                        'customer_bank_receipt_id' => $customerBankReceipt->id,
                        'sale_id' => $item['sale_id'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
    
                CustomerBankReceiptItem::insert($items);
            }

            // Prepare Customer Bank Receipt Taxes for Bulk Insert
            $taxes = [];
            if (!empty($data['customer_bank_receipt_taxes'])){
                foreach ($data['customer_bank_receipt_taxes'] as $item) {
                    $taxes[] = [
                        'customer_bank_receipt_id' => $customerBankReceipt->id,
                        'tax_account_id' => $item['tax_account_id'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
    
                CustomerBankReceiptTax::insert($taxes);
            }

            DB::commit();
            return [
                'success' => true,
                'customerBankReceipt' => $customerBankReceipt
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);

        try {
            DB::beginTransaction();

            // Update Customer Bank Receipt
            $customerBankReceipt = $model->update([
                'customer_id' => $data['customer_id'],
                'bank_account_id' => $data['bank_account_id'],
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'total_amount' => $data['total_amount'],
                'received_amount' => $data['received_amount'],
                'description'          => $data['description'],
                'on_account' => $data['on_account'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Customer Bank Receipt Items for Bulk Insert
            $items = [];

            if (!empty($data['customer_bank_receipt_items'])) {

                CustomerBankReceiptItem::where('customer_bank_receipt_id', $id)->delete();

                foreach ($data['customer_bank_receipt_items'] as $item) {
                    $items[] = [
                        'customer_bank_receipt_id' => $id,
                        'sale_id' => $item['sale_id'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                CustomerBankReceiptItem::insert($items);
            }

            // Prepare Customer Bank Receipt Taxes for Bulk Insert
            $taxes = [];
            if (!empty($data['customer_bank_receipt_taxes'])){

                CustomerBankReceiptTax::where('customer_bank_receipt_id', $id)->delete();

                foreach ($data['customer_bank_receipt_taxes'] as $item) {
                    $taxes[] = [
                        'customer_bank_receipt_id' => $id,
                        'tax_account_id' => $item['tax_account_id'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
    
                CustomerBankReceiptTax::insert($taxes);
            }

            DB::commit();
            return [
                'success' => true,
                'customerBankReceipt' => $customerBankReceipt
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function postCustomerBankReceipt($id)
    {
        try {

            $customerBankReceipt = $this->model->where('id', $id)
                ->with(['customerBankReceiptItems'])
                ->first();

            DB::beginTransaction();

            if ($customerBankReceipt->id == $id && $customerBankReceipt->status == 'APPROVED') {
                return [
                    'success' => false,
                    'message' => "Customer Bank Receipt already posted"
                ];
            }

            $total_debit = (float) $customerBankReceipt->total_amount;
            $total_credit = (float) $customerBankReceipt->cheque_amount + $customerBankReceipt->less_tax_amount;

            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $customerBankReceipt->id,
                'transactionable_type' => CustomerBankReceipt::class,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // vendor transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $customerBankReceipt->vendor_account_id,
                'amount' => $customerBankReceipt->total_amount,
                'type' => 'DEBIT',
                'description' => $customerBankReceipt->description,
                'reference' => $customerBankReceipt->code,
            ]);
            
            // bank transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $customerBankReceipt->bank_account_id,
                'amount' => $customerBankReceipt->cheque_amount,
                'type' => 'CREDIT',
                'description' => $customerBankReceipt->description,
                'reference' => $customerBankReceipt->code,
            ]);

            // less Tax transaction
            if($customerBankReceipt->less_tax_amount != 0 && $customerBankReceipt->cheque_amount == $customerBankReceipt->total_amount){
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $customerBankReceipt->less_tax_account_id,
                    'amount' => $customerBankReceipt->less_tax_amount,
                    'type' => 'CREDIT',
                    'description' => $customerBankReceipt->description,
                    'reference' => $customerBankReceipt->code,
                ]);
            }
            
            $customerBankReceipt->update([
                'status' => 'APPROVED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            // category transaction
            foreach ($customerBankReceipt->customerBankReceiptItems as $customerBankReceiptItem) {
                $purchaseVoucher = PurchaseVoucher::where('id',$customerBankReceiptItem->purchase_voucher_id)->first();
                $purchaseVoucher->update([
                    'paid_amount' => $purchaseVoucher->paid_amount + $customerBankReceiptItem->amount
                ]);
            }


            DB::commit();
            return [
                'success' => true,
                'customerBankReceipt' => $customerBankReceipt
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
