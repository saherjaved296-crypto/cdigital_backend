<?php

namespace App\Repositories\Interfaces;

interface VendorBankPaymentRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getPurchaseVoucher($id);
    public function getVendorPurchaseVouchers($id);
    public function postVendorBankPayment($id);
    public function getVendorBankPayments();
    public function getPostedVendorBankPayments();


}
