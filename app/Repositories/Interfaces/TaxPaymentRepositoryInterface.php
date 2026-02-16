<?php

namespace App\Repositories\Interfaces;

interface TaxPaymentRepositoryInterface
{
    public function all();

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function getVbpvTaxes($data);

    public function updateTaxPaymentStatus($id, $status);

    public function getTaxPayments();
}
