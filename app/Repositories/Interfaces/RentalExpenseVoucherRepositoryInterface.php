<?php

namespace App\Repositories\Interfaces;

interface RentalExpenseVoucherRepositoryInterface
{
    public function all();

    public function find($period);

    public function create(array $data);

    public function update(array $data);
}
