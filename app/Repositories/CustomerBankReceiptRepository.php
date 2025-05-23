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
use App\Models\Sale;
use App\Models\SaleCustomerBankReceipt;
use App\Models\SaleCustomerBankReceiptTax;
use App\Models\SaleTax;
use App\Models\TotalSaleTax;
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
            'saleCustomerBankReceipts.saleCustomerBankReceiptTaxes.tax',
            'saleCustomerBankReceipts.saleInvoice',
            'totalSaleTaxes',
            'createdBy',
            'approvedBy'
        ])->findOrFail($id);
    }

    public function create(array $data)
    {
        $code_response = generateCode('customer_bank_receipts', 'CBR');

        try {
            DB::beginTransaction();

            // Create Customer Bank Receipt
            $customerBankReceipt = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'customer_id' => $data['customer_id'],
                'bank_account_id' => $data['bank_account_id'],
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'total_amount' => $data['total_sale_invoice_amount'],
                'cheque_amount' => $data['total_cheque_amount'],
                'description'          => $data['description'],
                'on_account' => $data['on_account'],
                'created_by_id'    => Auth::id(),
                'created_at'       => now(),
            ]);

            $total_sale_taxes = [];
            if (!empty($data['total_sale_taxes'])) {
                foreach ($data['total_sale_taxes'] as $tax) {
                    if ($tax['tax_amount'] != 0) {
                        $total_sale_taxes[] = [
                            'customer_bank_receipt_id' => $customerBankReceipt->id,
                            'tax_id' => $tax['tax_id'],
                            'amount' => $tax['tax_amount'],
                            'created_by_id'           => Auth::id(),
                            'updated_by_id'           => Auth::id(),
                        ];
                    }
                }
                TotalSaleTax::insert($total_sale_taxes);
            }

            $taxes = [];

            if (!empty($data['sale_invoices'])){

                foreach ($data['sale_invoices'] as $sale_invoice) {

                    $saleInvoice = Sale::find($sale_invoice['sale_invoice_id']);
                    $saleInvoice->update([
                        'paid_amount' => $saleInvoice->paid_amount + $sale_invoice['current_sale_invoice_amount'],
                    ]);

                   $saleCustomerBankReceipt = SaleCustomerBankReceipt::create([
                        'customer_bank_receipt_id' => $customerBankReceipt->id,
                        'sale_invoice_id' => $sale_invoice['sale_invoice_id'],
                        'amount'                => $sale_invoice['current_sale_invoice_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ]);

                    if (!empty($sale_invoice['taxes'])){
                        foreach ($sale_invoice['taxes'] as $tax)
                        {
                            if($tax['current_tax_pay_amount'] != 0){

                            $saleInvoiceTax = SaleTax::where(['sale_id' => $sale_invoice['sale_invoice_id'], 'tax_id' => $tax['tax_id']])->first();
                            $saleInvoiceTax->update([
                                'paid_amount' => $saleInvoiceTax->paid_amount + $tax['current_tax_pay_amount']
                            ]);
                            
                                $taxes[] = [
                                    'sale_cbr_id' => $saleCustomerBankReceipt->id,
                                    'tax_id' => $tax['tax_id'],
                                    'amount' => $tax['current_tax_pay_amount'],
                                    'created_by_id'           => Auth::id(),
                                    'updated_by_id'           => Auth::id(),
                                ];
                            }

                        }

                        SaleCustomerBankReceiptTax::insert($taxes);
                    }
                }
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
                'description'          => $data['description'],
                'total_amount' => $data['total_sale_invoice_amount'],
                'cheque_amount' => $data['total_cheque_amount'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // update total taxes
            if (!empty($data['total_sale_taxes'])){
                foreach ($data['total_sale_taxes'] as $tax)
                {
                    if($tax['tax_amount'] > 0){
                        TotalSaleTax::where('id', $tax['total_sale_tax_id'])->update([
                        'amount' => $tax['tax_amount'],
                        'updated_by_id' => Auth::id(),
                        ]);
                    }
                    else{
                        TotalSaleTax::where('id', $tax['total_sale_tax_id'])->delete();
                    }
                }
            }

            if (!empty($data['sale_invoices'])){

                foreach ($data['sale_invoices'] as $sale_invoice) {

                    $saleInvoice = Sale::find($sale_invoice['sale_invoice_id']);
                    $saleCbr = SaleCustomerBankReceipt::where('id', $sale_invoice['sale_customer_bank_receipt_id'])->first();
                    $newPaidAmount = $saleInvoice->paid_amount - $saleCbr->amount + $sale_invoice['current_sale_invoice_amount'];

                    $saleInvoice->update([
                        'paid_amount' => $newPaidAmount,
                    ]);

                    // update SaleCustomerBankReceipt
                    SaleCustomerBankReceipt::where('id', $sale_invoice['sale_customer_bank_receipt_id'])->update([
                        'amount' => $sale_invoice['current_sale_invoice_amount'],
                        'updated_by_id' => Auth::id(),
                    ]);

                    if (!empty($sale_invoice['taxes'])){
                        foreach ($sale_invoice['taxes'] as $tax)
                        {
                            $saleInvoiceTax = SaleTax::where(['sale_id' => $sale_invoice['sale_invoice_id'], 'tax_id' => $tax['tax_id']])->first();
                            $saleCbrTax = SaleCustomerBankReceiptTax::where('id', $tax['sale_cbr_tax_id'])->first();
                            $newTaxPaidAmount = $saleInvoiceTax->paid_amount - $saleCbrTax->amount + $tax['current_tax_pay_amount'];

                            $saleInvoiceTax->update([
                                'paid_amount' => $newTaxPaidAmount,
                            ]);

                            if($tax['current_tax_pay_amount'] > 0){
                                SaleCustomerBankReceiptTax::where('id', $tax['sale_cbr_tax_id'])->update([
                                'amount' => $tax['current_tax_pay_amount'],
                                'created_by_id'           => Auth::id(),
                                'updated_by_id'           => Auth::id(),
                                ]);
                            }
                            else{
                                SaleCustomerBankReceiptTax::where('id', $tax['sale_cbr_tax_id'])->delete();
                            }
                        }
                    }
                }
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
            if ($customerBankReceipt->less_tax_amount != 0 && $customerBankReceipt->cheque_amount == $customerBankReceipt->total_amount) {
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
                $saleInvoice = SaleInvoice::where('id', $customerBankReceiptItem->purchase_voucher_id)->first();
                $saleInvoice->update([
                    'paid_amount' => $saleInvoice->paid_amount + $customerBankReceiptItem->amount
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
