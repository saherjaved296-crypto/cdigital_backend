<?php

namespace App\Repositories\Interfaces;

interface SaleInvoiceRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getSaleInvoices();
    public function postSaleInvoice($id);
}
