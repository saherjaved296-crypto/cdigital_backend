<?php

namespace App\Repositories;

use App\Models\OperatingAgreementInstallment;
use App\Models\RentalBankPaymentVoucher;
use App\Repositories\Interfaces\RentalBankPaymentVoucherRepositoryInterface;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
                $subQuery->where('vendor_account_id', $vendorId);
            });
        })->where(function ($query) {
            $query->where('status', 'POSTED');
            $query->whereNotNull('journal_voucher_id');
            $query->whereNotNull('rental_expense_voucher_id');
        })->with('agreement.vendor')->get()->map(function ($rental) {
            return [
                ...$rental->toArray(),
                'installment_amount' => round($rental->installment_amount, 2),
                'tax_amount' => 0,
                'net_payable' => round($rental->installment_amount, 2),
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
        return $this->model->all();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        Log::info($data);
        try {
            DB::beginTransaction();
            $data['company_id'] = Auth::user()?->company_id;
            $data['date'] = Carbon::parse($data['date']);
            $rbpv = $this->model->create($data);
            foreach ($data['installments'] as $rental) {
                if (in_array($rental['id'], $data['selected'])) {
                    $obj = OperatingAgreementInstallment::findOrFail($data['id']);
                    $obj->update([
                        'rbpv_id' => $rbpv->id,
                        'updated_by_id' => Auth::id(),
                    ]);
                }
            }
            DB::commit();

            return [
                'data' => null,
                'success' => false,
                'message' => 'Rental Bank Payment voucher created successfuly.',
            ];
        } catch (Exception $ex) {
            DB::rollback();

            return [
                'data' => null,
                'success' => false,
                'message' => $ex->getMessage().' at line '.$ex->getLine(),
            ];
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $model->update($data);

        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();

        return $model;
    }
}
