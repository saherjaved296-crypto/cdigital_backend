<?php

namespace App\Repositories;

use App\Models\CustomerAndVendor;
use App\Models\PurchaseVoucher;
use App\Models\PurchaseVoucherTax;
use App\Models\PvVbpv;
use App\Models\PvVbpvTax;
use App\Models\Tax;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\VbpvTax;
use App\Models\VendorBankPayment;
use App\Repositories\Interfaces\VendorBankPaymentRepositoryInterface;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VendorBankPaymentRepository implements VendorBankPaymentRepositoryInterface
{
    protected $model;

    public function __construct(VendorBankPayment $model)
    {
        $this->model = $model;
    }

    public function all($data)
    {
        $itemsPerPage = $data['itemsPerPage'] ?? 10;
        $search = $data['search'] ?? '';
        $status = $data['status'] ?? '';

        return $this->model
            ->CompanyFilter()
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'LIKE', "%{$search}%")
                        ->orWhereHas('chartOfAccount.customerAndVendors', function ($q) use ($search) {
                            $q->where('name', 'LIKE', "%{$search}%");
                        })->orWhereHas('bankChartOfAccount', function ($query) use ($search) {
                            $query->where('name', 'LIKE', "%{$search}%");
                        });
                });
            })->with([
                'attachment',
                'reason',
                'chartOfAccount.customerAndVendors:id,chart_of_account_id,name',
                'bankChartOfAccount:id,name',
            ])->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        $searchCode = request('code');
        $vendorBankPayment = $this->model->with([
            'pvVbpvs.pvVbpvTaxs.tax',
            'chequable',
            'pvVbpvs' => function ($query) {
                $query->with(['purchaseVoucher' => function ($subQuery) {
                    $subQuery->withTotalPaidAndRemaining();
                    $subQuery->with(['purchaseVoucherTaxes.tax']);
                }]);
            },
            'chartOfAccount.customerAndVendors',
            'bankChartOfAccount',
            'vbpvTaxes.tax.vendorTaxAccount',
            'lessTaxChartOfAccount',
            'attachment',
            'creator',
            'approved_by',
        ])
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->orWhere('code', $searchCode);
            })
            ->first();

        if (! $vendorBankPayment) {
            return [
                'success' => false,
                'message' => 'Vendor Bank Payment not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $vendorBankPayment,
        ];

    }

    public function create(array $data)
    {
        $code_response = generateCode('vendor_bank_payments', 'VBPV');
        $vendor = CustomerAndVendor::where('id', $data['vendor_id'])->first();

        try {
            DB::beginTransaction();

            // Create Vendor Bank Payment
            $vendorBankPayment = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'vendor_account_id' => $vendor->chart_of_account_id,
                'bank_account_id' => $data['bank_account_id'],
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'description' => $data['description'],
                'total_amount' => $data['total_voucher_amount'],
                'cheque_amount' => $data['total_cheque_amount'],
                'on_account' => $data['on_account'],
                'created_by_id' => Auth::id(),
                'created_at' => now(),
            ]);

            $vendorBankPayment->chequable()->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['total_cheque_amount'],
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'payments/vendor-bank-payments');

                $vendorBankPayment->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            $vbpv_taxes = [];

            // insert total withholding tax if provided by user
            if ($data['total_with_holding_tax_amount'] != 0) {
                $withHoldingTax = Tax::CompanyFilter()->where('is_withholding', 1)->first();
                VbpvTax::create([
                    'vendor_bank_payment_id' => $vendorBankPayment->id,
                    'tax_id' => $withHoldingTax->id,
                    'amount' => $data['total_with_holding_tax_amount'],
                    'created_by_id' => Auth::id(),
                    'updated_by_id' => Auth::id(),
                ]);
            }

            if (! empty($data['total_pv_taxes'])) {
                foreach ($data['total_pv_taxes'] as $tax) {
                    if ($tax['tax_amount'] != 0) {
                        $vbpv_taxes[] = [
                            'vendor_bank_payment_id' => $vendorBankPayment->id,
                            'tax_id' => $tax['tax_id'],
                            'amount' => $tax['tax_amount'],
                            'created_by_id' => Auth::id(),
                            'updated_by_id' => Auth::id(),
                        ];
                    }
                }
                VbpvTax::insert($vbpv_taxes);
            }



            if (! empty($data['purchase_vouchers'])) {
                foreach ($data['purchase_vouchers'] as $voucher) {
                    if ($voucher['is_selected']) {
                        $purchaseVoucher = PurchaseVoucher::find($voucher['voucher_id']);

                        //Sync Total paid amount of voucher after successful commit.
                        DB::afterCommit(function () use ($purchaseVoucher) {
                            optional($purchaseVoucher)->syncPaidAmount();
                        });

                        $pvVbpv = PvVbpv::create([
                            'vendor_bank_payment_id' => $vendorBankPayment->id,
                            'purchase_voucher_id' => $voucher['voucher_id'],
                            'amount' => $voucher['current_voucher_amount'],
                            'created_by_id' => Auth::id(),
                            'updated_by_id' => Auth::id(),
                        ]);

                        // insert withholding tax
                        if ($voucher['with_holding_tax'] != 0) {
                            PvVbpvTax::create([
                                'pv_vbpv_id' => $pvVbpv->id,
                                'purchase_voucher_tax_id' => null,
                                'tax_id' => $withHoldingTax->id,
                                'amount' => $voucher['with_holding_tax'],
                                'created_by_id' => Auth::id(),
                                'updated_by_id' => Auth::id(),
                            ]);
                        }

                        if (! empty($voucher['taxes'])) {
                            foreach ($voucher['taxes'] as $tax) {
                                if ($tax['current_tax_pay_amount'] > 0) {
                                    $pvVbpvTax = PvVbpvTax::create( [
                                        'pv_vbpv_id' => $pvVbpv->id,
                                        'purchase_voucher_tax_id' => $tax['purchase_voucher_tax_id'],
                                        'tax_id' => $tax['tax_id'],
                                        'amount' => $tax['current_tax_pay_amount'],
                                        'created_by_id' => Auth::id(),
                                        'updated_by_id' => Auth::id(),
                                    ]);

                                    //Sync Tax paid amount after successful commit.
                                    DB::afterCommit(function () use ($pvVbpvTax) {
                                        $pvVbpvTax->syncPurchaseVoucherTax();
                                    });
                                }
                            }
                        }
                    }
                }
            }

            DB::commit();

            return [
                'success' => true,
                'vendorBankPayment' => $vendorBankPayment,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $vendorBankPayment = $this->model->findOrFail($id);
        $vendor = CustomerAndVendor::where('id', $data['vendor_id'])->first();
        if (! $vendorBankPayment) {
            return [
                'success' => false,
                'message' => 'Vendor Bank Payment not found.',
            ];
        }
        if ($vendorBankPayment->status == 'POSTED') {
            return [
                'success' => false,
                'message' => 'Vendor Bank Payment already POSTED, cannot be updated.',
            ];
        }
        try {
            DB::beginTransaction();

            // Update Vendor Bank Payment
            $vendorBankPayment->update([
                'vendor_account_id' => $vendor->chart_of_account_id,
                'bank_account_id' => $data['bank_account_id'],
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'description' => $data['description'],
                'total_amount' => $data['total_voucher_amount'],
                'cheque_amount' => $data['total_cheque_amount'],
                'on_account' => $data['on_account'],
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $vendorBankPayment->chequable()->update([
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['total_cheque_amount'],
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'updated_by_id' => Auth::id(),
            ]);

            if ($data['on_account']) {

                $vendorBankPayment->pvVbpvs->map(function ($item) {
                    //Sync Paid Amount of any previously attached purchase voucher
                    DB::afterCommit(function () use ($item) {
                        $item->purchaseVoucher->syncPaidAmount();
                    });

                    $item->pvVbpvTaxs->map(function ($pvVbpvTax) {
                        //Sync paid amount of purchase voucher tax
                        DB::afterCommit(function () use ($pvVbpvTax) {
                            $pvVbpvTax->syncPurchaseVoucherTax();
                        });
                        //Remove linked purchase voucher Tax entry
                        $pvVbpvTax->delete();
                    });
                    //Remove linked purchased voucher entry
                    $item->delete();
                });

                // Remove any linked withholding Tax record
                $vendorBankPayment->vbpvTaxes->map(function ($item){
                    $item->delete();
                });

                // insert total withholding tax if provided by user
                if ($data['total_with_holding_tax_amount'] > 0) {
                    $withHoldingTax = Tax::CompanyFilter()->where('is_withholding', 1)->first();
                    VbpvTax::create([
                        'vendor_bank_payment_id' => $vendorBankPayment->id,
                        'tax_id' => $withHoldingTax->id,
                        'amount' => $data['total_with_holding_tax_amount'],
                        'created_by_id' => Auth::id(),
                        'updated_by_id' => Auth::id(),
                    ]);
                }

                DB::commit();

                return [
                    'success' => true,
                    'vendorBankPayment' => $vendorBankPayment,
                ];
            }

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'payments/vendor-bank-payments');

                // Check if attachment exists
                if ($vendorBankPayment->attachment) {
                    // update existing attachment
                    $vendorBankPayment->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $vendorBankPayment->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            $withHoldingTax = Tax::CompanyFilter()->where('is_withholding', 1)->first();

            if ($data['total_with_holding_tax_amount'] > 0) {
                // Update withholding tax amount
                if ($data['total_with_holding_tax_id']) {
                    VbpvTax::where('id', $data['total_with_holding_tax_id'])->update([
                        'amount' => $data['total_with_holding_tax_amount'],
                        'updated_by_id' => Auth::id(),
                    ]);
                } else {
                    VbpvTax::create([
                        'vendor_bank_payment_id' => $vendorBankPayment->id,
                        'tax_id' => $withHoldingTax->id,
                        'amount' => $data['total_with_holding_tax_amount'],
                        'created_by_id' => Auth::id(),
                        'updated_by_id' => Auth::id(),
                    ]);
                }
            } else {
                // Delete the withholding tax record if amount is 0 or less
                VbpvTax::where('id', $data['total_with_holding_tax_id'])->delete();
            }

            // update other total taxes
            if (! empty($data['total_pv_taxes'])) {
                foreach ($data['total_pv_taxes'] as $tax) {
                    if ($tax['tax_amount'] > 0) {
                        if ($tax['vbpv_tax_id']) {
                            VbpvTax::where('id', $tax['vbpv_tax_id'])->update([
                                'amount' => $tax['tax_amount'],
                                'updated_by_id' => Auth::id(),
                            ]);
                        } else {
                            VbpvTax::create([
                                'vendor_bank_payment_id' => $vendorBankPayment->id,
                                'tax_id' => $tax['tax_id'],
                                'amount' => $tax['tax_amount'],
                                'created_by_id' => Auth::id(),
                                'updated_by_id' => Auth::id(),
                            ]);
                        }
                    } else {
                        VbpvTax::where('id', $tax['vbpv_tax_id'])->delete();
                    }
                }
            }

            if (! empty($data['purchase_vouchers'])) {
                foreach ($data['purchase_vouchers'] as $key => $voucher) {
                    if ($voucher['is_selected'] == true) {
                        $purchaseVoucher = PurchaseVoucher::find($voucher['voucher_id']);

                        if ($voucher['pv_vbpv_id'] > 0) {
                            $pvVbpv = PvVbpv::where('id', $voucher['pv_vbpv_id'])->first();
                        } else {
                            $pvVbpv = PvVbpv::create([
                                'vendor_bank_payment_id' => $vendorBankPayment->id,
                                'purchase_voucher_id' => $voucher['voucher_id'],
                                'amount' => $voucher['current_voucher_amount'],
                                'created_by_id' => Auth::id(),
                                'updated_by_id' => Auth::id(),
                            ]);
                        }

//                        $newPaidAmount = ($purchaseVoucher->paid_amount - $pvVbpv->amount) + $voucher['current_voucher_amount'];
//
//                        $purchaseVoucher->update([
//                            'paid_amount' => $newPaidAmount,
//                        ]);
                        DB::afterCommit(function () use ($purchaseVoucher) {
                            optional($purchaseVoucher)->syncPaidAmount();
                        });

                        // update PvVbpv
                        $pvVbpv->update([
                            'amount' => $voucher['current_voucher_amount'],
                            'updated_by_id' => Auth::id(),
                        ]);

                        // update withholding tax
                        if ($voucher['with_holding_tax'] > 0) {
                            if ($voucher['with_holding_tax_id']) {
                                $pvVbpvTax = PvVbpvTax::find($voucher['with_holding_tax_id']);
                                $pvVbpvTax->update([
                                    'amount' => $voucher['with_holding_tax'],
                                    'updated_by_id' => Auth::id(),
                                ]);
                            } else {
                                PvVbpvTax::create([
                                    'pv_vbpv_id' => $pvVbpv->id,
                                    'purchase_voucher_tax_id' => null,
                                    'tax_id' => $withHoldingTax->id,
                                    'amount' => $voucher['with_holding_tax'],
                                    'created_by_id' => Auth::id(),
                                    'updated_by_id' => Auth::id(),
                                ]);
                            }
                        } else {
                            PvVbpvTax::where('id', $voucher['with_holding_tax_id'])->delete();
                        }

                        if (! empty($voucher['taxes'])) {
                            foreach ($voucher['taxes'] as $tax) {
                                if ($tax['current_tax_pay_amount'] > 0) {
                                    if ($tax['pv_vbpv_tax_id']) {
                                        $pvVbpvTax = PvVbpvTax::find($tax['pv_vbpv_tax_id']);
                                        $pvVbpvTax->update([
                                            'amount' => $tax['current_tax_pay_amount'],
                                            'updated_by_id' => Auth::id(),
                                        ]);
                                        $pvVbpvTax->syncPurchaseVoucherTax();
                                    } else {
                                        $pvVbpvTax = PvVbpvTax::create([
                                            'pv_vbpv_id' => $pvVbpv->id,
                                            'purchase_voucher_tax_id' => $tax['purchase_voucher_tax_id'],
                                            'tax_id' => $tax['tax_id'],
                                            'amount' => $tax['current_tax_pay_amount'],
                                            'created_by_id' => Auth::id(),
                                            'updated_by_id' => Auth::id(),
                                        ]);
                                        $pvVbpvTax->syncPurchaseVoucherTax();
                                    }
                                } else {
                                    $pvVbpvTax = PvVbpvTax::find($tax['pv_vbpv_tax_id']);
                                    if($pvVbpvTax){
                                        $pvVbpvTax->delete();
                                    }
                                }
                            }
                        }
                    } else {
                        $pvVbpv = PvVbpv::find($voucher['pv_vbpv_id']);
                        $purchaseVoucher = PurchaseVoucher::find($voucher['voucher_id']);

                        if($pvVbpv && $purchaseVoucher){
                            $purchaseVoucher->update([
                                'paid_amount' => $purchaseVoucher->paid_amount - $pvVbpv->amount,
                            ]);
                            PvVbpvTax::where('pv_vbpv_id', $pvVbpv->id)->delete();
                            $pvVbpv->delete();
                        }
                    }
                }
            }

            DB::commit();

            return [
                'success' => true,
                'vendorBankPayment' => $vendorBankPayment,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function postVendorBankPayment($id)
    {
        try {

            $vendorBankPayment = $this->model->where('id', $id)
                ->with(['vbpvTaxes.tax.vendorTaxAccount'])
                ->first();

            DB::beginTransaction();

            $total_taxes_amount = collect($vendorBankPayment->vbpvTaxes)->sum('amount');

            $total_debit = (float) $vendorBankPayment->total_amount;
            $total_credit = (float) $vendorBankPayment->cheque_amount + $total_taxes_amount;

            if ($total_debit != $total_credit) {
                return [
                    'success' => false,
                    'message' => 'Debit amount and Credit amount must be equal.',
                ];
            }

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $vendorBankPayment->id,
                'transactionable_type' => VendorBankPayment::class,
                'date' => $vendorBankPayment->date,
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            // vendor transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $vendorBankPayment->vendor_account_id,
                'amount' => $vendorBankPayment->total_amount,
                'type' => 'DEBIT',
                'description' => $vendorBankPayment->description,
                'reference' => $vendorBankPayment->code,
            ]);

            // bank transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $vendorBankPayment->bank_account_id,
                'amount' => $vendorBankPayment->cheque_amount,
                'type' => 'CREDIT',
                'description' => $vendorBankPayment->description,
                'reference' => $vendorBankPayment->code,
            ]);

            foreach ($vendorBankPayment->vbpvTaxes as $vbpvTax) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $vbpvTax->tax->vendor_tax_account_id,
                    'amount' => $vbpvTax->amount,
                    'type' => 'CREDIT',
                    'description' => $vendorBankPayment->description,
                    'reference' => $vendorBankPayment->code,
                ]);
            }

            $vendorBankPayment->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            DB::commit();

            return [
                'success' => true,
                'vendorBankPayment' => $vendorBankPayment,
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

    public function getPurchaseVoucher($id)
    {
        return PurchaseVoucher::whereColumn('paid_amount', '<', 'total_amount')->whereHas('vendor.customerAndVendors', function ($query) use ($id) {
            return $query->where('id', $id)->where('type', 'VENDOR');
        })->with('purchaseVoucherTaxes.tax')->get();
    }

    public function getVendorPurchaseVouchers($vendor_id)
    {
        $vendor = CustomerAndVendor::where('id', $vendor_id)->first();

        $data['purchaseVouchers'] = $vouchers = PurchaseVoucher::query()
            ->where('vendor_account_id', $vendor->chart_of_account_id)
            ->where('status', 'POSTED')
            ->with([
                'purchaseVoucherItems.account',
                'purchaseVoucherTaxes',
            ])
            ->withTotalPaidAndRemaining()   // scope function on Purchase Voucher
            ->havingRaw('total_paid < total_amount')
            ->get();

        $purchaseVoucher_ids = $vouchers->pluck('id');

        $data['taxes'] = Tax::whereHas('purchaseVoucherTaxes', function ($query) use ($purchaseVoucher_ids) {
            $query->whereIn('purchase_voucher_id', $purchaseVoucher_ids);
        })->get()->map(function ($item) {
            return [
                'tax_id' => $item->id,      //Being used at frontend
                ...$item->toArray(),
            ];
        });

        return $data;
    }

    public function getVendorBankPayments()
    {
        $vendorBankPayments = $this->model
            ->CompanyFilter()
            ->when(request()->has('vendor_account_id'), function ($query) {
                return $query->where('vendor_account_id', request()->input('vendor_account_id'))
                    ->where('on_account', 1)
                    ->whereColumn('adjusted_amount', '!=', 'total_amount');
            })
            ->when(request()->boolean('is_report'), function ($query) {
                $query->where('status', 'POSTED');
            })
            ->with('chartOfAccount.customerAndVendors')
            ->get();

        if (! $vendorBankPayments) {
            return [
                'success' => false,
                'message' => 'Vendor Bank Payments not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $vendorBankPayments,
        ];
    }
}
