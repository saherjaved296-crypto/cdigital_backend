<?php

namespace App\Repositories\Interfaces;

interface PurchaseOrderRepositoryInterface
{
    public function all();
    public function find($id);
    public function getPurchaseOrder($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function approve($id);
    public function getPurchaseOrders();

}
