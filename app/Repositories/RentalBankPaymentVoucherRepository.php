<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use App\Models\OperatingAgreementInstallment;
use App\Models\RentalBankPaymentVoucher;
use App\Repositories\Interfaces\RentalBankPaymentVoucherRepositoryInterface;
use App\Services\Base64FileUploader;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RentalBankPaymentVoucherRepository implements RentalBankPaymentVoucherRepositoryInterface
{
    protected $model;

    public function __construct(RentalBankPaymentVoucher $model)
    {
        $this->model = $model;
    }

    public function getNextCode()
    {
        return generateCode('rental_bank_payment_vouchers', 'RBPV')['code'];
    }

    public function getVendorExpensedPayments($vendorId)
    {
        $rentals = OperatingAgreementInstallment::where(function ($query) use ($vendorId) {
            $query->whereHas('agreement', function ($subQuery) use ($vendorId) {
                $subQuery->where('vendor_id', $vendorId);
            });
        })->where(function ($query) {
            $query->where('status', 'POSTED');
            $query->whereNotNull('journal_voucher_id');
            $query->whereNotNull('rental_expense_voucher_id');
            $query->whereNull('rbpv_id');
        })->with('agreement.vendor.chartOfAccount')->get()->map(function ($rental) {
            $tax_rate = $rental->agreement?->vendor?->chartOfAccount?->rate ?? 0;
            $tax_amount = round($rental->installment_amount * $tax_rate / 100, 2);

            return [
                ...$rental->toArray(),
                'installment_amount' => round($rental->installment_amount, 2),
                'tax_amount' => $tax_amount,
                'net_payable' => round($rental->installment_amount - $tax_amount, 2),
            ];
        });

        return [
            'data' => $rentals,
            'success' => true,
            'message' => '',
        ];
    }

    public function all()
    {
        $status = request()->get('status', '');
        $itemsPerPage = (int) request('itemsPerPage', 10);
        $search = request('search');

        if ($itemsPerPage < 1 || $itemsPerPage > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }

        $rbpvs = $this->model->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })->when($search, function ($query) use ($search) {
            $query->where('code', 'LIKE', "%{$search}%");
            // $query->orWhere('reference_number', 'LIKE', "%{$search}%");
            $query->orWhere('description', 'LIKE', "%{$search}%");
        })->with(['bank:id,name'])->paginate($itemsPerPage)->appends(request()->query());

        return [
            'data' => $rbpvs,
            'success' => true,
            'message' => '',
        ];
    }

    public function find($id)
    {
        $rbpv = $this->model->findOrFail($id);
        $rbpv->load([
            'createdBy',
            'updatedBy',
            'approvedBy',
            'vendor',
            'bank',
            'installments.agreement',
            'attachment',
        ]);

        return [
            'data' => $rbpv,
            'message' => '',
            'success' => true,
        ];
    }

    public function getJvAccounts()
    {
        return [
            'rentalSupplierExpenseAccount' => ChartOfAccount::whereHas('accountCategory', function ($query) {
                $query->whereName('Rental Supplier Tax');
            })->first(),
            'investorExpense' => ChartOfAccount::whereHas('accountCategory', function ($query) {
                $query->whereName('Investor Expense');
            })->first(),
        ];
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();
            $code = generateCode('rental_bank_payment_vouchers', 'RBPV');
            $data['code'] = $code['code'];
            $data['number'] = $code['number'];
            $data['company_id'] = Auth::user()?->company_id;
            $data['date'] = Carbon::parse($data['date']);
            $rbpv = $this->model->create($data);
            foreach ($data['installments'] as $rental) {
                if (in_array($rental['id'], $data['selected'])) {
                    $obj = OperatingAgreementInstallment::findOrFail($rental['id']);
                    $obj->update([
                        'tax_amount' => $rental['tax_amount'],
                        'net_payable' => $rental['net_payable'],
                        'rbpv_id' => $rbpv->id,
                        'updated_by_id' => Auth::id(),
                    ]);
                }
            }

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'rbpv');

                $rbpv->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }
            DB::commit();

            return [
                'data' => $rbpv,
                'success' => true,
                'message' => 'Rental Bank Payment voucher created successfuly.',
            ];
        } catch (Exception $ex) {
            DB::rollback();

            return [
                'data' => null,
                'success' => false,
                'message' => $ex->getMessage().' at line'.$ex->getLine(),
            ];
        }
    }

    public function update($id, array $data)
    {
        try {
            DB::beginTransaction();
            $data['date'] = Carbon::parse($data['date']);
            $rbpv = $this->model->findOrFail($id);
            $rbpv->update($data);
            foreach ($data['installments'] as $rental) {
                if (in_array($rental['id'], $data['selected'])) {
                    $obj = OperatingAgreementInstallment::findOrFail($rental['id']);
                    $obj->update([
                        'tax_amount' => $rental['tax_amount'],
                        'net_payable' => $rental['net_payable'],
                        'rbpv_id' => $rbpv->id,
                        'updated_by_id' => Auth::id(),
                    ]);
                }
            }
            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'rbpv');

                $rbpv->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }
            DB::commit();

            return [
                'data' => $rbpv,
                'success' => true,
                'message' => 'Rental Bank Payment voucher updated successfuly.',
            ];
        } catch (Exception $ex) {
            DB::rollback();

            return [
                'data' => null,
                'success' => false,
                'message' => $ex->getMessage().' at line'.$ex->getLine(),
            ];
        }
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();

        return [
            'data' => null,
            'success' => false,
            'message' => 'Rental Payment voucher deleted successfuly.',
        ];
    }
}
