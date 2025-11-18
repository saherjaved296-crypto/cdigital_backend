<?php

namespace App\Repositories\Interfaces;

interface CustomerRefundVoucherRepositoryInterface
{
    public function all();

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function getCustomerBankReceipts($id);

    public function postCustomerRefundVoucher($id);

    public function getCustomerRefundVouchers();

    public function getCustomerRefundVoucherJournal(?array $data);
}
