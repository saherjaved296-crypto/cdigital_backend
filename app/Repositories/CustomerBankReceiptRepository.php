<?php

namespace App\Repositories;

use App\Models\Tax;
use App\Models\Sale;
use App\Models\SaleTax;
use App\Models\Transaction;
use App\Models\TotalSaleTax;
use App\Models\AccountCategory;
use App\Models\CustomerAndVendor;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerBankReceipt;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomerBankReceiptTax;
use App\Models\CustomerBankReceiptItem;
use App\Models\SaleCustomerBankReceipt;
use App\Models\SaleCustomerBankReceiptTax;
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
        $status =  request()->get('status', '');
        return $this->model
            ->CompanyFilter()
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->with('attachment', 'reason')->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        $searchCode = request('code');
        $customerBankReceipt = $this->model->with([
            'customerBankReceiptItems.sale',
            'customerBankReceiptItems.chartOfAccount',
            'customerBankReceiptTaxes.taxAccount.accountCategories',
            'saleCustomerBankReceipts.saleCustomerBankReceiptTaxes.tax',
            'saleCustomerBankReceipts.saleInvoice',
            'totalSaleTaxes.tax.companyTaxAccount',
            'bankChartOfAccount',
            'customer.chartOfAccount',
            'attachment',
            'createdBy',
            'approvedBy'
        ])
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->orWhere('code', $searchCode);
            })
            ->first();

        if (!$customerBankReceipt) {
            return [
                'success' => false,
                'message' => 'Cusomer Bank Receipt not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $customerBankReceipt
        ];
    }

    public function create(array $data)
    {
        // return [
        //         'success' => true,
        //         'customerBankReceipt' => $data
        //     ];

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
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'description'          => $data['description'],
                'on_account' => $data['on_account'],
                'created_by_id'    => Auth::id(),
                'created_at'       => now(),
            ]);

            $customerBankReceipt->chequable()->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['total_cheque_amount'],
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'type' => 'DEBIT',
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'sales/customer-bank-reciepts');

                $customerBankReceipt->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            $withHoldingTax = Tax::CompanyFilter()->where('is_withholding', 1)->first();

            // insert total withholding tax
            if ($data['total_with_holding_tax_amount'] != 0) {
                TotalSaleTax::create([
                    'customer_bank_receipt_id' => $customerBankReceipt->id,
                    'tax_id' => $withHoldingTax->id,
                    'amount' => $data['total_with_holding_tax_amount'],
                    'created_by_id'           => Auth::id(),
                    'updated_by_id'           => Auth::id(),
                ]);
            }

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

            if (!empty($data['sale_invoices'])) {

                foreach ($data['sale_invoices'] as $sale_invoice) {
                    if ($sale_invoice['is_selected']) {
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

                        // insert withholding tax
                        if ($sale_invoice['with_holding_tax'] != 0) {
                            SaleCustomerBankReceiptTax::create([
                                'sale_cbr_id' => $saleCustomerBankReceipt->id,
                                'tax_id' => $withHoldingTax->id,
                                'amount' => $sale_invoice['with_holding_tax'],
                                'created_by_id'           => Auth::id(),
                                'updated_by_id'           => Auth::id(),
                            ]);
                        }

                        if (!empty($sale_invoice['taxes'])) {
                            foreach ($sale_invoice['taxes'] as $tax) {
                                if ($tax['current_tax_pay_amount'] != 0) {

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
            }

            // insert accounts
            $other_accounts = [];
            if (!empty($data['other_accounts'])) {
                foreach ($data['other_accounts'] as $account) {
                    $other_accounts[] = [
                        'customer_bank_receipt_id' => $customerBankReceipt->id,
                        'account_id' => $account['account_id'],
                        'amount' => $account['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
                CustomerBankReceiptItem::insert($other_accounts);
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
        $customerBankReceipt = $this->model->findOrFail($id);
        if( !$customerBankReceipt) {
            return [
                'success' => false,
                'message' => 'Purchase Requisition not found.'
            ];
        }
        if ($customerBankReceipt->status == 'POSTED') {
            return [
                'success' => false,
                'message' => "Customer Bank Receipt already POSTED, cannot be updated."
            ];
        }

        try {
            DB::beginTransaction();

            // Update Customer Bank Receipt
            $customerBankReceipt->update([
                'customer_id' => $data['customer_id'],
                'bank_account_id' => $data['bank_account_id'],
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'description'          => $data['description'],
                'on_account' => $data['on_account'],
                'total_amount' => $data['total_sale_invoice_amount'],
                'cheque_amount' => $data['total_cheque_amount'],
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            $customerBankReceipt->chequable()->update([
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['total_cheque_amount'],
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'updated_by_id' => Auth::id(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'sales/customer-bank-reciepts');

                // Check if attachment exists
                if ($customerBankReceipt->attachment) {
                    // update existing attachment
                    $customerBankReceipt->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $customerBankReceipt->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            $taxes = [];

            // check if sale invoices were inserted in creation or want to insert now
            if ($data['no_sale_invoice']) {
                $withHoldingTax = Tax::CompanyFilter()->where('is_withholding', 1)->first();

                // insert total withholding tax
                if ($data['total_with_holding_tax_amount'] != 0) {
                    TotalSaleTax::create([
                        'customer_bank_receipt_id' => $customerBankReceipt->id,
                        'tax_id' => $withHoldingTax->id,
                        'amount' => $data['total_with_holding_tax_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ]);
                }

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


                // user wants to insert sale invoices now 
                if (!empty($data['sale_invoices'])) {

                    foreach ($data['sale_invoices'] as $sale_invoice) {
                        if ($sale_invoice['is_selected']) {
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

                            // insert withholding tax
                            if ($sale_invoice['with_holding_tax'] != 0) {
                                SaleCustomerBankReceiptTax::create([
                                    'sale_cbr_id' => $saleCustomerBankReceipt->id,
                                    'tax_id' => $withHoldingTax->id,
                                    'amount' => $sale_invoice['with_holding_tax'],
                                    'created_by_id'           => Auth::id(),
                                    'updated_by_id'           => Auth::id(),
                                ]);
                            }

                            if (!empty($sale_invoice['taxes'])) {
                                foreach ($sale_invoice['taxes'] as $tax) {
                                    if ($tax['current_tax_pay_amount'] != 0) {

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
                }
            } else {
                // user wants to update the existing sale invoices
                if (!empty($data['sale_invoices'])) {

                    foreach ($data['sale_invoices'] as $sale_invoice) {

                        if ($sale_invoice['is_selected']) {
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

                            // update withholding tax
                            if ($sale_invoice['with_holding_tax'] > 0) {
                                SaleCustomerBankReceiptTax::where('id', $sale_invoice['with_holding_tax_id'])->update([
                                    'amount' => $sale_invoice['with_holding_tax'],
                                    'updated_by_id'           => Auth::id(),
                                ]);
                            } else {
                                SaleCustomerBankReceiptTax::where('id', $sale_invoice['with_holding_tax_id'])->delete();
                            }

                            if (!empty($sale_invoice['taxes'])) {
                                foreach ($sale_invoice['taxes'] as $tax) {
                                    $saleInvoiceTax = SaleTax::where(['sale_id' => $sale_invoice['sale_invoice_id'], 'tax_id' => $tax['tax_id']])->first();
                                    $saleCbrTax = SaleCustomerBankReceiptTax::where('id', $tax['sale_cbr_tax_id'])->first();
                                    $newTaxPaidAmount = $saleInvoiceTax->paid_amount - $saleCbrTax->amount + $tax['current_tax_pay_amount'];

                                    $saleInvoiceTax->update([
                                        'paid_amount' => $newTaxPaidAmount,
                                    ]);

                                    if ($tax['current_tax_pay_amount'] > 0) {
                                        SaleCustomerBankReceiptTax::where('id', $tax['sale_cbr_tax_id'])->update([
                                            'amount' => $tax['current_tax_pay_amount'],
                                            'created_by_id'           => Auth::id(),
                                            'updated_by_id'           => Auth::id(),
                                        ]);
                                    } else {
                                        SaleCustomerBankReceiptTax::where('id', $tax['sale_cbr_tax_id'])->delete();
                                    }
                                }
                            }
                        }
                    }
                }

                if ($data['total_with_holding_tax_amount'] > 0) {
                    // Update withholding tax amount
                    TotalSaleTax::where('id', $data['total_with_holding_tax_id'])->update([
                        'amount' => $data['total_with_holding_tax_amount'],
                        'updated_by_id' => Auth::id(),
                    ]);
                } else {
                    // Delete the withholding tax record if amount is 0 or less
                    TotalSaleTax::where('id', $data['total_with_holding_tax_id'])->delete();
                }

                // update total taxes
                if (!empty($data['total_sale_taxes'])) {
                    foreach ($data['total_sale_taxes'] as $tax) {
                        if ($tax['tax_amount'] > 0) {
                            TotalSaleTax::where('id', $tax['total_sale_tax_id'])->update([
                                'amount' => $tax['tax_amount'],
                                'updated_by_id' => Auth::id(),
                            ]);
                        } else {
                            TotalSaleTax::where('id', $tax['total_sale_tax_id'])->delete();
                        }
                    }
                }
            }

            // insert accounts
            $other_accounts = [];
            if (!empty($data['other_accounts'])) {

                // delete all old accounts
                CustomerBankReceiptItem::where('customer_bank_receipt_id', $customerBankReceipt->id)->delete();

                foreach ($data['other_accounts'] as $account) {
                    $other_accounts[] = [
                        'customer_bank_receipt_id' => $customerBankReceipt->id,
                        'account_id' => $account['account_id'],
                        'amount' => $account['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
                CustomerBankReceiptItem::insert($other_accounts);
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
                ->with(['totalSaleTaxes', 'customer'])
                ->first();

            DB::beginTransaction();

            $total_taxes_amount = collect($customerBankReceipt->totalSaleTaxes)->sum('amount');

            $total_credit = (float) $customerBankReceipt->total_amount;
            $total_debit = (float) $customerBankReceipt->cheque_amount + $total_taxes_amount;

            if ($total_debit != $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $customerBankReceipt->id,
                'transactionable_type' => CustomerBankReceipt::class,
                'date' => $customerBankReceipt->date,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // customer transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $customerBankReceipt->customer->chart_of_account_id,
                'amount' => $customerBankReceipt->total_amount,
                'type' => 'CREDIT',
                'description' => $customerBankReceipt->description,
                'reference' => $customerBankReceipt->code,
            ]);

            // bank transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $customerBankReceipt->bank_account_id,
                'amount' => $customerBankReceipt->cheque_amount,
                'type' => 'DEBIT',
                'description' => $customerBankReceipt->description,
                'reference' => $customerBankReceipt->code,
            ]);

            // Tax transaction
            foreach ($customerBankReceipt->totalSaleTaxes as $tax) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $tax->tax->company_tax_account_id,
                    'amount' => $tax->amount,
                    'type' => 'DEBIT',
                    'description' => $customerBankReceipt->description,
                    'reference' => $customerBankReceipt->code,
                ]);
            }


            $customerBankReceipt->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);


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

   

    public function getCustomerBankReceipts(){
        $customerBankPaymentsReceipts = $this->model
        ->CompanyFilter()
        ->when(request()->has('customer_id'), function ($query) {
            return $query->where('customer_id', request()->input('customer_id'))
                ->where('on_account', 1)
                ->whereColumn('adjusted_amount', '!=', 'total_amount');
        })
        ->with('customer')
        ->when(request()->boolean('is_posted'), function ($query) {
                $query->where('status','POSTED');
        })
        ->get();
        if(!$customerBankPaymentsReceipts){
            return [
            'success' => false,
            'message' => 'Customer Bank Payments Receipts not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $customerBankPaymentsReceipts,
        ];
    }
}
