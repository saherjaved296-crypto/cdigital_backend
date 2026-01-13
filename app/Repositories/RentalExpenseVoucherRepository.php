<?php

namespace App\Repositories;

use App\Models\OperatingAgreementInstallment;
use App\Repositories\Interfaces\RentalExpenseVoucherRepositoryInterface;

class RentalExpenseVoucherRepository implements RentalExpenseVoucherRepositoryInterface
{
    protected $model;

    public function all()
    {
        $status = request()->get('status', '');
        $installments = OperatingAgreementInstallment::where(function ($query) use ($status) {
            $query->when($status, function ($q) use ($status) {
                $q->whereStatus($status);
            })->orWhere('status', 'PENDING')
                ->whereHave('agreement', function ($query) {
                    $query->where('status', 'POSTED');
                });
        })->get();

        // TODO : Incomplete yet
        return $installments;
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
}
