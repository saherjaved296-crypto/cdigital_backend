<?php

namespace App\Repositories\Interfaces;

interface PurchaseQuotationRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function approve($id);
    public function getPurchaseQuotation($id);
    public function getPurchaseQuotations();

}
