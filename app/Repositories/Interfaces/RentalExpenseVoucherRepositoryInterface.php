<?php

namespace App\Repositories\Interfaces;

interface RentalExpenseVoucherRepositoryInterface
{
    public function all();

    public function getDueInstallments($due_date);

    public function find($period);

    public function create(array $data);

    public function update(array $data);

    public function delete($id);
}
