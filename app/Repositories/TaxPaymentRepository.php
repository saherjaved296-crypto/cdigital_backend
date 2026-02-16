<?php

namespace App\Repositories;

use App\Models\Tax;
use App\Models\VbpvTax;
use App\Models\TaxPayment;
use App\Models\VbpvTpvTax;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\VendorBankPayment;
use Illuminate\Support\Facades\DB;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\TaxPaymentRepositoryInterface;
use Log;

class TaxPaymentRepository implements TaxPaymentRepositoryInterface
{
    protected $model;

    public function __construct(TaxPayment $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        $status = request()->get('status', '');
        $row = (int)request('row', 10);
        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $taxPayment = $this->model::CompanyFilter()->with('vbpvTpvTaxs', 'company', 'attachment', 'reason')->filter(request(['search']))
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()->paginate($row)->appends(request()->query());

        return $taxPayment;
    }

    public function find($id)
    {
        $searchCode = request('code');
        $taxPayment = $this->model->with('vbpvTpvTaxs.tax.vendorTaxAccount', 'chequable', 'bank_account', 'createdBy', 'approved_by', 'attachment')
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->orWhere('code', $searchCode);
            })
            ->first();

        if (!$taxPayment) {
            return [
                'success' => false,
                'message' => 'Tax Payment not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $taxPayment
        ];

    }

    public function getVbpvTaxes($data)
    {
        Log::info("Tax Ids: " . json_encode(request()->tax_ids));
        Log::info("Vendor Bank Payment IDs: " . json_encode(request('vendor_bank_payment_ids')));

        $taxIds = request()->tax_ids ?? [];
        $vbpvIds = request()->vendor_bank_payment_ids ?? [];

        $data['vendorBankPaymentVouchers'] = VendorBankPayment::CompanyFilter()
            ->where('status', 'POSTED')
            ->whereHas('vbpvTaxes', function ($query) use ($taxIds, $vbpvIds) {
                $query->where(function ($q) use ($taxIds, $vbpvIds) {
                    $q->whereIn('tax_id', $taxIds)
                        ->where('is_paid', false);

                    if ($vbpvIds) {
                        $q->orWhereIn('vendor_bank_payment_id', $vbpvIds);
                    }
                });
            })
            ->with(['vbpvTaxes' => function ($query) use ($taxIds, $vbpvIds) {
                $query->where(function ($q) use ($taxIds, $vbpvIds) {
                    $q->whereIn('tax_id', $taxIds)
                        ->where('is_paid', false);

                    if ($vbpvIds) {
                        $q->orWhereIn('vendor_bank_payment_id', $vbpvIds);
                    }
                });
            }])
            ->get();

        $data['taxes'] = Tax::whereIn('id', $taxIds)->get();

        return $data;
    }

    public function create(array $data)
    {

        $code_response = generateCode('tax_payments', 'TPV');
        $code_response = generateCode('tax_payments', 'TPV');
        // return $code_response;
        try {
            DB::beginTransaction();
            // Create Purchase Voucher
            $taxPayment = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['bank_account_id'],
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'total_amount' => $data['amount'],
                'description' => $data['description'],
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            $taxPayment->chequable()->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['amount'],
                'type' => 'CREDIT',
                'chequable_date' => formatDateYmd($data['date']),
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'payments/tax-payments');

                $taxPayment->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            // Prepare Purchase Voucher Items for Bulk Insert
            $VendorBankPaymentTaxPaymentVouchers = [];

            if (!empty($data['payment_vouchers'])) {
                foreach ($data['payment_vouchers'] as $payment_voucher) {
                    foreach ($payment_voucher['voucher_taxes'] as $voucher_tax) {
                        if ($voucher_tax['is_selected']) {
                            $VendorBankPaymentTaxPaymentVouchers[] = [
                                'tax_payment_id' => $taxPayment->id,
                                'vendor_bank_payment_id' => $payment_voucher['vendor_bank_payment_id'],
                                'tax_id' => $voucher_tax['tax_id'],
                                'vbpv_tax_id' => $voucher_tax['vbpv_tax_id'],
                                'amount' => $voucher_tax['amount'],
                                'created_by_id' => Auth::id(),
                                'updated_by_id' => Auth::id(),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];

                            VbpvTax::where('id', $voucher_tax['vbpv_tax_id'])
                                ->update([
                                    'is_paid' => true,
                                    'updated_by_id' => Auth::id(),
                                    'updated_at' => now(),
                                ]);
                        }
                    }
                }
                VbpvTpvTax::insert($VendorBankPaymentTaxPaymentVouchers);
            }

            DB::commit();
            return [
                'success' => true,
                'data' => $taxPayment
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $taxPayment = $this->model->findOrFail($id);
        if (!$taxPayment) {
            // ✅ Return array instead of Response
            return [
                'success' => false,
                'message' => 'Tax Payment not found.',
                'status' => 404
            ];
        }

        if ($taxPayment->status == 'POSTED') {
            return [
                'success' => false,
                'message' => "Tax Payment already POSTED, cannot be updated.",
                'status' => 422
            ];
        }
        try {
            DB::beginTransaction();
            // Create Purchase Voucher
            $taxPayment->update([
                'bank_account_id' => $data['bank_account_id'],
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'total_amount' => $data['amount'],
                'description' => $data['description'],
                'updated_by_id' => Auth::id(),
                'updated_at' => now(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'payments/tax-payments');

                // Check if attachment exists
                if ($taxPayment->attachment) {
                    // update existing attachment
                    $taxPayment->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $taxPayment->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            $taxPayment->chequable()->update([
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['amount'],
                'type' => 'CREDIT',
                'chequable_date' => formatDateYmd($data['date']),
                'updated_by_id' => Auth::id(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $VendorBankPaymentTaxPaymentVouchers = [];

            if (!empty($data['payment_vouchers'])) {
                VbpvTpvTax::where('tax_payment_id', $id)->forceDelete();
                foreach ($data['payment_vouchers'] as $payment_voucher) {
                    foreach ($payment_voucher['voucher_taxes'] as $voucher_tax) {
                        if ($voucher_tax['is_selected']) {
                            $VendorBankPaymentTaxPaymentVouchers[] = [
                                'tax_payment_id' => $taxPayment->id,
                                'vendor_bank_payment_id' => $payment_voucher['vendor_bank_payment_id'],
                                'tax_id' => $voucher_tax['tax_id'],
                                'vbpv_tax_id' => $voucher_tax['vbpv_tax_id'],
                                'amount' => $voucher_tax['amount'],
                                'created_by_id' => Auth::id(),
                                'updated_by_id' => Auth::id(),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];

                            VbpvTax::where('id', $voucher_tax['vbpv_tax_id'])
                                ->update([
                                    'is_paid' => true,
                                    'updated_by_id' => Auth::id(),
                                    'updated_at' => now(),
                                ]);
                        }else {
                            VbpvTax::where('id', $voucher_tax['vbpv_tax_id'])
                                ->update([
                                    'is_paid' => false,
                                    'updated_by_id' => Auth::id(),
                                    'updated_at' => now(),
                                ]);
                        }
                    }
                }
                VbpvTpvTax::insert($VendorBankPaymentTaxPaymentVouchers);
            }


            DB::commit();
            return [
                'success' => true,
                'data' => $taxPayment
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateTaxPaymentStatus($id, $status)
    {
        try {
            $taxPayment = $this->model->where('id', $id)
                ->with(['bank_account', 'vbpvTpvTaxs'])
                ->first();

            // return $taxPayment;
            if ($taxPayment->id == $id && $taxPayment->status == 'POSTED') {
                return [
                    'success' => false,
                    'message' => "Tax Payment already POSTED"
                ];
            }


            $total_debit = collect($taxPayment->vbpvTpvTaxs)->sum('amount');
            $total_credit = $taxPayment->total_amount;


            if ($total_debit != $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }

            DB::beginTransaction();

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $taxPayment->id,
                'transactionable_type' => TaxPayment::class,
                'date' => $taxPayment->date,
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            // vendor transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $taxPayment->bank_account_id,
                'amount' => $taxPayment->total_amount,
                'type' => 'CREDIT',
                'description' => $taxPayment->description,
                'reference' => $taxPayment->code,
            ]);
            // category transaction
            foreach ($taxPayment->vbpvTpvTaxs as $vbpvTpvTax) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $vbpvTpvTax->tax->vendor_tax_account_id,
                    'amount' => $vbpvTpvTax->amount,
                    'type' => 'DEBIT',
                    'description' => $taxPayment->description,
                    'reference' => $taxPayment->code,
                ]);
            }

            $taxPayment->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
                'updated_at' => now(),
            ]);

            DB::commit();

            return $taxPayment;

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

    public function getTaxPayments()
    {
        $taxPayments = $this->model->CompanyFilter()->where('status', 'POSTED')->get();
        if (!$taxPayments) {
            return [
                'success' => false,
                'message' => 'Tax Payments not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $taxPayments,
        ];
    }
}
