<?php

namespace App\Repositories;

use App\Models\OperatingAgreementInstallment;
use App\Models\RentalExpenseVoucher;
use App\Repositories\Interfaces\RentalExpenseVoucherRepositoryInterface;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RentalExpenseVoucherRepository implements RentalExpenseVoucherRepositoryInterface
{
    protected $model;

    public function __construct(RentalExpenseVoucher $model)
    {
        $this->model = $model;
    }

    public function getDueInstallments($period)
    {
        Log::info($period);
        Log::info(today());

        
        $dueInstallments = OperatingAgreementInstallment::where(function ($query) use ($period) {
            $query->whereHas('agreement', function ($sq) {
                $sq->whereStatus('POSTED');
            })->whereDate('period', '==', $period)
                ->whereDate('due_date', '<=', today())
                ->whereStatus('PENDING');
        })->with('agreement.vendor')->get();

        return $dueInstallments;
    }

    public function all()
    {
        $status = request()->get('status', '');
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $expenseVouchers = $this->model::CompanyFilter()
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })->with('reason')->latest()->paginate($row)
            ->appends(request()->query());

        return $expenseVouchers;
    }

    public function create($data)
    {
        try {
            $code = generateCode('rental_expense_vouchers', 'REV');
            $data['code'] = $code['code'];
            $data['number'] = $code['number'];
            $data['company_id'] = Auth::user()->company_id ?? null;
            $data['date'] = Carbon::now();

            Log::info($data);

            DB::beginTransaction();
            $rev = RentalExpenseVoucher::create($data);
            foreach ($data['installments'] as $rentalId) {

                $rental = OperatingAgreementInstallment::findOrFail($rentalId);
                $rental->update([
                    'rental_expense_voucher_id' => $rev->id,
                    'status' => 'EXPENSEd',
                ]);
            }
            DB::commit();

            return [
                'success' => true,
                'data' => null,
                'message' => 'Success',
            ];
        } catch (Exception $ex) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => $ex->getMessage().' at line '.$ex->getLine(),
            ];
        }
    }

    public function find($period)
    {
        //
    }

    public function update(array $data)
    {
        //
    }

    public function delete($id)
    {
        //
    }
}
