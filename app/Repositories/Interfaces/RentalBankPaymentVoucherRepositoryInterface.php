<?php

namespace App\Repositories\Interfaces;

interface RentalBankPaymentVoucherRepositoryInterface
{
    public function getNextCode();

    public function getVendorExpensedPayments($vendorId);

    public function all();

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function getJvAccounts();
}
