<?php

namespace App\Repositories;

use App\Models\Sale;
use App\Models\SaleTax;
use App\Models\SaleItem;
use App\Models\Projectable;
use App\Models\Transaction;
use App\Models\SaleAdjustment;
use App\Models\AccountCategory;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerBankReceipt;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\SaleInvoiceRepositoryInterface;

class SaleInvoiceRepository implements SaleInvoiceRepositoryInterface
{
    protected $model;

    public function __construct(Sale $model)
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
        $saleInvoice = $this->model->with(['customer.chartOfAccount', 'saleChartOfAccount', 'creator', 'approved_by', 'saleTaxes.tax.companyTaxAccount', 'saleAdjustments.customerBankReceipt', 'attachment',])
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->orWhere('code', $searchCode);
            })
            ->first();

        if (!$saleInvoice) {
            return [
                'success' => false,
                'message' => 'Sale Invoice not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $saleInvoice
        ];
    }

    public function create(array $data)
    {
        $sale = AccountCategory::CompanyFilter()->where('name', "Sale")->first();

        if (!$sale) {
            if (!$sale->chartOfAccount) {
                return [
                    'success' => false,
                    'message' => "Sales account does not exists"
                ];
            }
        }

        $code_response = generateCode('sales', 'SI');
        try {
            DB::beginTransaction();

            // Create Sale Invoice
            $saleInvoice = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'customer_id' => $data['customer_id'],
                'project_id' => $data['project_id'],
                'sale_account_id' => $sale->chartOfAccount->id,
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' => formatDateYmd($data['date']),
                'description'          => $data['description'],
                'amount' => $data['amount'],
                'total_tax_amount' => $data['total_tax_amount'],
                'total_amount' => $data['total_amount'],
                'paid_amount' => $data['adjustment_amount'],
                'created_by_id'    => Auth::id(),
                'created_at'       => now(),
            ]);

            if (!empty($data['project_id'])) {
                $saleInvoice->projectable()->create([
                    'company_id' => Auth::user()->company_id,
                    'project_id' => $data['project_id'],
                    'projectable_id' => $saleInvoice->id,
                    'projectable_type' => Sale::class,
                    'amount' => $data['total_amount'],
                    'type' => 'CREDIT',
                    'date' => formatDateYmd($data['date']),
                    'created_by_id'    => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                ]);
            }

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'sales/sale-invoices');

                $saleInvoice->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            // Prepare Advance Payment for Bulk Insert
            $advance_payments = [];
            if (!empty($data['advance_payments'])) {
                foreach ($data['advance_payments'] as $advance_payment) {
                    $advance_payments[] = [
                        'sale_invoice_id' => $saleInvoice->id,
                        'customer_bank_receipt_id' => $advance_payment['cbr_id'],
                        'amount'                => $advance_payment['current_adjusted_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];

                    $customerBankReceipt = CustomerBankReceipt::find($advance_payment['cbr_id']);

                    $newAdjustedAmount = $customerBankReceipt->adjusted_amount + $advance_payment['current_adjusted_amount'];
                    $customerBankReceipt->update([
                        'adjusted_amount' => $newAdjustedAmount
                    ]);
                }

                SaleAdjustment::insert($advance_payments);
            }


            // Prepare Sale Invoice Items for Bulk Insert
            $taxes = [];
            if (!empty($data['taxes'])) {
                foreach ($data['taxes'] as $tax) {
                    if ($tax['amount'] == 0) {
                        continue;
                    }
                    $taxes[] = [
                        'sale_id' => $saleInvoice->id,
                        'tax_id' => $tax['tax_id'],
                        'amount'                => $tax['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                SaleTax::insert($taxes);
            }

            DB::commit();
            return [
                'success' => true,
                'saleInvoice' => $saleInvoice
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $saleInvoice = $this->model->findOrFail($id);
        if( !$saleInvoice) {
            return [
                'success' => false,
                'message' => 'Sale Invoice not found.'
            ];
        }
        if ($saleInvoice->status == 'POSTED') {
            return [
                'success' => false,
                'message' => "Sale Invoice already POSTED, cannot be updated."
            ];
        }
        try {
            DB::beginTransaction();

            // Update Sale Invoice
            $saleInvoice->update([
                'customer_id' => $data['customer_id'],
                'project_id' => $data['project_id'],
                'date' => formatDateYmd($data['date']),
                'description'          => $data['description'],
                'amount' => $data['amount'],
                'total_tax_amount' => $data['total_tax_amount'],
                'total_amount' => $data['total_amount'],
                'paid_amount' => $data['adjustment_amount'],
                'updated_by_id'    => Auth::id(),
            ]);

            if (!empty($data['project_id'])) {
                $saleInvoice->projectable()->update([
                    'project_id' => $data['project_id'],
                    'amount' => $data['total_amount'],
                    'date' => formatDateYmd($data['date']),
                    'updated_by_id'    => Auth::id(),
                ]);
            }

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'sales/sale-invoices');

                // Check if attachment exists
                if ($saleInvoice->attachment) {
                    // update existing attachment
                    $saleInvoice->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $saleInvoice->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            // Prepare Advance Payment for Bulk Insert
            if (!empty($data['advance_payments'])) {

                foreach ($data['advance_payments'] as $advance_payment) {

                    $customerBankReceipt = CustomerBankReceipt::find($advance_payment['cbr_id']);
                    $saleAdjustment = SaleAdjustment::find($advance_payment['sale_adj_id']);

                    $newAdjustedAmount = ($customerBankReceipt->adjusted_amount - $saleAdjustment->amount) + $advance_payment['current_adjusted_amount'];

                    $customerBankReceipt->update([
                        'adjusted_amount' => $newAdjustedAmount
                    ]);

                    $saleAdjustment->update([
                        'amount' => $advance_payment['current_adjusted_amount'],
                        'updated_by_id' => Auth::id(),
                    ]);
                }
            }

            // Prepare Sale Invoice Items for Bulk Insert
            $taxes = [];
            if (!empty($data['taxes'])) {
                SaleTax::where('sale_id', $saleInvoice->id)->delete();
                foreach ($data['taxes'] as $tax) {
                    if ($tax['amount'] == 0) {
                        continue;
                    }
                    $taxes[] = [
                        'sale_id' => $saleInvoice->id,
                        'tax_id' => $tax['tax_id'],
                        'amount'                => $tax['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                SaleTax::insert($taxes);
            }

            DB::commit();
            return [
                'success' => true,
                'saleInvoice' => $saleInvoice
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function postSaleInvoice($id)
    {
        try {

            $saleInvoice = $this->model->where('id', $id)
                ->with(['saleTaxes.tax', 'customer.chartOfAccount', 'saleChartOfAccount'])
                ->first();

            if (!$saleInvoice) {
                return [
                    'success' => false,
                    'message' => "Sale Invoice not found."
                ];
            }
            if ($saleInvoice->status == 'POSTED') {
                return [
                    'success' => false,
                    'message' => "Sale Invoice already posted."
                ];
            }

            // $saleInvoice->customer->chartOfAccount->id
            $total_debit = (float) $saleInvoice->total_amount;
            $total_taxes = (float) collect($saleInvoice->saleTaxes)->sum('amount');
            $amount_with_out_tax = (float) $saleInvoice->amount;

            $total_credit = $total_taxes + $amount_with_out_tax;
            if ($total_debit != $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }

            DB::beginTransaction();

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $saleInvoice->id,
                'transactionable_type' => Sale::class,
                'date' => $saleInvoice->date,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // Customer Transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $saleInvoice->customer->chartOfAccount->id,
                'amount' => $saleInvoice->total_amount,
                'type' => 'DEBIT',
                'description' => $saleInvoice->description,
                'reference' => $saleInvoice->code,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // Sale Transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $saleInvoice->sale_account_id,
                'amount' => $saleInvoice->amount,
                'type' => 'CREDIT',
                'description' => $saleInvoice->description,
                'reference' => $saleInvoice->code,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);



            foreach ($saleInvoice->saleTaxes as $tax) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $tax->tax->company_tax_account_id,
                    'amount' => $tax->amount,
                    'type' => 'CREDIT',
                    'description' => $saleInvoice->description,
                    'reference' => $saleInvoice->code,
                    'created_by_id'    => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                ]);
            }

            $saleInvoice->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);


            DB::commit();
            return [
                'success' => true,
                'saleInvoice' => $saleInvoice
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

    public function getSaleInvoices()
    {
        $saleInvoices = $this->model
            ->CompanyFilter()
            ->when(request()->has('customer_id'), function ($query) {
                return $query->where('customer_id', request()->input('customer_id'))->whereColumn('paid_amount', '<', 'total_amount');
            })
            ->with('saleTaxes.tax')
            ->when(request()->boolean('is_posted'), function ($query) {
                $query->where('status', 'POSTED');
            })
            ->get();

        if (!$saleInvoices) {
            return [
                'success' => false,
                'message' => 'Sale Invoices not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $saleInvoices,
        ];
    }

    public function getCustomerSaleInvoice($customer_id)
    {
        return $this->model->where('customer_id', $customer_id)->with('saleTaxes')->get();
    }
}
