<?php

namespace App\Repositories;

use App\Models\OperatingAgreementInstallment;
use App\Models\RentalExpenseVoucher;
use App\Repositories\Interfaces\RentalExpenseVoucherRepositoryInterface;

class RentalExpenseVoucherRepository implements RentalExpenseVoucherRepositoryInterface
{
    protected $model;

    public function __construct(RentalExpenseVoucher $model)
    {
        $this->model = $model;
    }

    public function getDueInstallments($due_date)
    {
        $dueInstallments = OperatingAgreementInstallment::where(function ($query) use ($due_date) {
            $query->whereHas('agreement', function ($sq) {
                $sq->whereStatus('POSTED');
            })->whereDate('due_date', '>=', $due_date);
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
        //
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
