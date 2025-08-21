<?php

namespace App\Repositories;

use App\Models\Tax;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\PurchaseOrder;
use App\Models\Adjustmentable;
use App\Models\ChartOfAccount;
use App\Helpers\ResponseHelper;
use App\Models\PurchaseVoucher;
use App\Models\VendorDebitNote;
use App\Models\CustomerAndVendor;
use App\Models\Projectable;
use App\Models\PurchaseRequisition;
use App\Models\TransactionDetail;
use App\Models\VendorBankPayment;
use App\Models\PurchaseVoucherTax;
use Illuminate\Support\Facades\DB;
use App\Models\PurchaseVoucherItem;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\PurchaseVoucherRepositoryInterface;

class PurchaseVoucherRepository implements PurchaseVoucherRepositoryInterface
{
    protected $model;

    public function __construct(PurchaseVoucher $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        $status =  request()->get('status', '');
        return $this->model->CompanyFilter()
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
        $purchaseVoucher = $this->model->with(
            [
                'vendor.customerAndVendors',
                'purchaseVoucherItems.account',
                'purchaseVoucherItems.extensionable',
                'purchaseVoucherTaxes.tax.companyTaxAccount',
                'vbpvAdjustments',
                'dnAdjustments',
                'attachment',
                'createdBy',
                'approvedBy',
                'company'
            ]
        )
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->orWhere('code', $searchCode);
            })
            ->first();

        if (!$purchaseVoucher) {
            return [
                'success' => false,
                'message' => 'Purchase Voucher not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $purchaseVoucher
        ];
    }

    public function create(array $data)
    {
        $code_response = generateCode('purchase_vouchers', 'PV');
        $vendor = CustomerAndVendor::where('id', $data['vendor_id'])->first();
        $vendorAccount = ChartOfAccount::find($vendor->chart_of_account_id);
        $tax_amount = ($data['total_amount'] * $vendorAccount->rate) / 100;
        $purchaseRequisition = PurchaseRequisition::find($data['purchase_requisition_id']);
        $projectId = $purchaseRequisition->project_id;




        try {
            DB::beginTransaction();

            // Create Purchase Voucher
            $purchaseVoucher = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'purchase_requisition_id' => $data['purchase_requisition_id'],
                'vendor_account_id' => $vendorAccount->id,
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' => formatDateYmd($data['date']),
                'bill_invoice_date' => formatDateYmd($data['bill_invoice_date']),
                'bill_invoice_number' => $data['bill_invoice_number'],
                'total_amount' => $data['total_amount'],
                'paid_amount' => $data['adjustment_amount'],
                'tax_amount' => $tax_amount,
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            if (!empty($projectId)) {
                $purchaseVoucher->projectable()->create([
                    'company_id' => Auth::user()->company_id,
                    'project_id' => $projectId,
                    'projectable_id' => $purchaseVoucher->id,
                    'projectable_type' => PurchaseVoucher::class,
                    'amount' => $purchaseVoucher->total_amount,
                    'type' => 'DEBIT',
                    'date' => formatDateYmd($data['date']),
                    'created_by_id'    => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                ]);
            }



            if (!empty($data['account_info'])) {
                foreach ($data['account_info'] as $account) {
                    $purchaseVoucherItem = PurchaseVoucherItem::create([
                        'purchase_voucher_id' => $purchaseVoucher->id,
                        'account_id' => $account['account_id'],
                        'amount'                => $account['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ]);

                    if (!empty($account['extensions'])) {
                        foreach ($account['extensions'] as $extension) {
                            $purchaseVoucherItem->extensionable()->create([
                                'company_id' => Auth::user()->company_id,
                                'extension_id' => $extension['extension_id'],
                                'project_id' => $projectId ?? null,
                                'project_site_id' => $extension['project_site_id'] ?? null,
                                'amount' => $extension['amount'],
                                'km_quantity' => $extension['km_quantity'],
                                'description' => $extension['description'],
                                'date' => formatDateYmd($extension['date']),
                                'created_by_id'    => Auth::id(),
                                'updated_by_id'    => Auth::id(),
                            ]);
                        }
                    }
                }
            }

            // Prepare Purchase Voucher Taxes for Bulk Insert
            $taxes = [];
            if (!empty($data['taxes'])) {
                foreach ($data['taxes'] as $tax) {
                    if($tax['tax_amount'] <= 0) {
                        continue; 
                    }
                    $taxes[] = [
                        'purchase_voucher_id' => $purchaseVoucher->id,
                        'tax_id' => $tax['tax_id'],
                        'amount'                => $tax['tax_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                PurchaseVoucherTax::insert($taxes);
            }


            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'purchases/vouchers');

                $purchaseVoucher->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            // Prepare Advance Payment for Bulk Insert
            $advance_payments = [];
            if (!empty($data['advance_payments'])) {
                foreach ($data['advance_payments'] as $advance_payment) {
                    $advance_payments[] = [
                        'purchase_voucher_id' => $purchaseVoucher->id,
                        'adjustmentable_id' => $advance_payment['vbp_id'],
                        'adjustmentable_type' => VendorBankPayment::class,
                        'amount'                => $advance_payment['current_adjusted_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];

                    $vendorBankPayment = VendorBankPayment::find($advance_payment['vbp_id']);
                    $newAdjustedAmount = $vendorBankPayment->adjusted_amount + $advance_payment['current_adjusted_amount'];
                    $vendorBankPayment->update([
                        'adjusted_amount' => $newAdjustedAmount
                    ]);
                }

                Adjustmentable::insert($advance_payments);
            }

            // Prepare Debit Note for Bulk Insert
            $debit_notes = [];
            if (!empty($data['debit_notes'])) {
                foreach ($data['debit_notes'] as $debit_note) {
                    $debit_notes[] = [
                        'purchase_voucher_id' => $purchaseVoucher->id,
                        'adjustmentable_id' => $debit_note['debit_note_id'],
                        'adjustmentable_type' => VendorDebitNote::class,
                        'amount'                => $debit_note['debit_note_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];

                    VendorDebitNote::where('id', $debit_note['debit_note_id'])->update([
                        'is_adjusted' => 1
                    ]);
                }

                Adjustmentable::insert($debit_notes);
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

    public function update($id, array $data)
    {
        $purchaseVoucher = $this->model->where('id', $id)->with('vbpvAdjustments', 'dnAdjustments')->first();
        if( !$purchaseVoucher) {
            return [
                'success' => false,
                'message' => 'Purchase Voucher not found.'
            ];
        }
        if ($purchaseVoucher->status == 'POSTED') {
            return [
                'success' => false,
                'message' => "Purchase Voucher already posted, cannot be updated."
            ];
        }
        $vendor = CustomerAndVendor::where('id', $data['vendor_id'])->first();
        $vendorAccount = ChartOfAccount::find($vendor->chart_of_account_id);
        $tax_amount = ($data['total_amount'] * $vendorAccount->rate) / 100;
        $purchaseRequisition = PurchaseRequisition::find($data['purchase_requisition_id']);
        $projectId = $purchaseRequisition->project_id;

        try {
            DB::beginTransaction();

            // Update Purchase Voucher
            $purchaseVoucher->update([
                'purchase_requisition_id' => $data['purchase_requisition_id'],
                'vendor_account_id' => $vendorAccount->id,
                'date' => formatDateYmd($data['date']),
                'bill_invoice_date' => formatDateYmd($data['bill_invoice_date']),
                'bill_invoice_number' => $data['bill_invoice_number'],
                'total_amount' => $data['total_amount'],
                'paid_amount' => $data['adjustment_amount'],
                'tax_amount' => $tax_amount,
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            if (!empty($projectId)) {
                $purchaseVoucher->projectable()->update([
                    'project_id' => $projectId,
                    'amount' => $data['total_amount'],
                    'date' => formatDateYmd($data['date']),
                    'updated_by_id'    => Auth::id(),
                ]);
            }



            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'purchases/vouchers');

                // Check if attachment exists
                if ($purchaseVoucher->attachment) {
                    // update existing attachment
                    $purchaseVoucher->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $purchaseVoucher->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            // Prepare Purchase Voucher Items for Bulk Insert
            if (!empty($data['account_info'])) {

                $items = PurchaseVoucherItem::where('purchase_voucher_id', $id)->get();

                foreach ($items as $item) {
                    $item->extensionable()->forceDelete();
                    $item->forceDelete();
                }


                foreach ($data['account_info'] as $account) {
                    $purchaseVoucherItem = PurchaseVoucherItem::create([
                        'purchase_voucher_id' => $purchaseVoucher->id,
                        'account_id' => $account['account_id'],
                        'amount'                => $account['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ]);

                    if (!empty($account['extensions'])) {
                        foreach ($account['extensions'] as $extension) {
                            $purchaseVoucherItem->extensionable()->create([
                                'company_id' => Auth::user()->company_id,
                                'extension_id' => $extension['extension_id'],
                                'project_id' => $projectId ?? null,
                                'project_site_id' => $extension['project_site_id'] ?? null,
                                'amount' => $extension['amount'],
                                'km_quantity' => $extension['km_quantity'],
                                'description' => $extension['description'],
                                'date' => formatDateYmd($extension['date']),
                                'created_by_id'    => Auth::id(),
                                'updated_by_id'    => Auth::id(),
                            ]);
                        }
                    }
                }
            }

            // Prepare Purchase Voucher Taxes for Bulk Insert
            $taxes = [];
            if (!empty($data['taxes'])) {

                PurchaseVoucherTax::where('purchase_voucher_id', $id)->delete();

                foreach ($data['taxes'] as $tax) {
                    if($tax['tax_amount'] <= 0) {
                        continue; 
                    }
                    $taxes[] = [
                        'purchase_voucher_id' => $id,
                        'tax_id' => $tax['tax_id'],
                        'amount'                => $tax['tax_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                PurchaseVoucherTax::insert($taxes);
            }

            // Prepare Advance Payment for Bulk Insert
            $advance_payments = [];
            if (!empty($data['advance_payments'])) {

                $purchaseVoucher->vbpvAdjustments()->detach();

                foreach ($data['advance_payments'] as $advance_payment) {

                    $advance_payments[] = [
                        'purchase_voucher_id' => $purchaseVoucher->id,
                        'adjustmentable_id' => $advance_payment['vbp_id'],
                        'adjustmentable_type' => VendorBankPayment::class,
                        'amount'                => $advance_payment['current_adjusted_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];

                    $vendorBankPayment = VendorBankPayment::find($advance_payment['vbp_id']);
                    $newAdjustedAmount = $advance_payment['current_adjusted_amount'];
                    $vendorBankPayment->update([
                        'adjusted_amount' => $newAdjustedAmount
                    ]);
                }

                Adjustmentable::insert($advance_payments);
            }

            // Prepare Debit Note for Bulk Insert
            $debit_notes = [];
            if (!empty($data['debit_notes'])) {

                $purchaseVoucher->dnAdjustments()->detach();

                foreach ($data['debit_notes'] as $debit_note) {
                    $debit_notes[] = [
                        'purchase_voucher_id' => $purchaseVoucher->id,
                        'adjustmentable_id' => $debit_note['debit_note_id'],
                        'adjustmentable_type' => VendorDebitNote::class,
                        'amount'                => $debit_note['debit_note_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];

                    VendorDebitNote::where('id', $debit_note['debit_note_id'])->update([
                        'is_adjusted' => 1
                    ]);
                }

                Adjustmentable::insert($debit_notes);
            }

            DB::commit();
            return [
                'success' => true,
                'data' => $purchaseVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function postPurchaseVoucher($id)
    {
        try {

            $purchase_voucher = $this->model->where('id', $id)
                ->with(['vendor', 'purchaseVoucherItems', 'purchaseVoucherTaxes.tax'])
                ->first();

            DB::beginTransaction();

            if ($purchase_voucher->id == $id && $purchase_voucher->status == 'POSTED') {
                return [
                    'success' => false,
                    'message' => "Purchase Voucher already posted"
                ];
            }

            $total_items_amount = collect($purchase_voucher->purchaseVoucherItems)->sum('amount');
            $total_taxes_amount = collect($purchase_voucher->purchaseVoucherTaxes)->sum('amount');



            $total_debit = $total_items_amount + $total_taxes_amount;
            $total_credit = $purchase_voucher->total_amount;

            if ($total_debit != $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }

            $purchase_voucher->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $purchase_voucher->id,
                'transactionable_type' => PurchaseVoucher::class,
                'date' => $purchase_voucher->date,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // vendor transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $purchase_voucher->vendor->id,
                'amount' => $purchase_voucher->total_amount,
                'type' => 'CREDIT',
                'description' => $purchase_voucher->description,
                'reference' => $purchase_voucher->code,
            ]);


            // category transaction
            foreach ($purchase_voucher->purchaseVoucherItems as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $item->account_id,
                    'amount' => $item->amount,
                    'type' => 'DEBIT',
                    'description' => $purchase_voucher->description,
                    'reference' => $purchase_voucher->code,
                ]);
            }


            // taxes transaction
            foreach ($purchase_voucher->purchaseVoucherTaxes as $voucherTax) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $voucherTax->tax->company_tax_account_id,
                    'amount' => $voucherTax->amount,
                    'type' => 'DEBIT',
                    'description' => $purchase_voucher->description,
                    'reference' => $purchase_voucher->code,
                ]);
            }


            DB::commit();
            return [
                'success' => true,
                'purchaseVoucher' => $purchase_voucher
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

    public function voucherSubCategories()
    {
        return  Category::whereNotNull('parent_id')->whereHas('chartOfAccount')->with('chartOfAccount')->get();
    }

    public function getVendorPurchaseVoucherTaxes($id)
    {
        return  $this->model->whereHas('purchaseVoucherTaxes')->get();
    }

    public function getPurchaseVouchers()
    {
        return  $this->model
            ->when(request()->has('vendor_id'), function ($query) {
                $query->where('vendor_account_id', request()->string('vendor_id'))
                    ->withSum('debitNotes as total_debit_note_amount', 'total_amount')
                    ->with(['purchaseVoucherItems.account', 'purchaseVoucherTaxes.tax']);
            })
            ->where('status', 'POSTED')
            ->get();
    }
}
