<?php

namespace App\Repositories\Interfaces;

interface PurchaseVoucherRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function voucherSubCategories();
    public function postPurchaseVoucher($id);
    public function getVendorPurchaseVoucherTaxes($id);
    public function getVendorPurchaseVouchers($vendor_account_id);
}
