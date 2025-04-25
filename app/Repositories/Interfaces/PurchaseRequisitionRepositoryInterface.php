<?php

namespace App\Repositories\Interfaces;

interface PurchaseRequisitionRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function approve($id);
    public function getRequisitions();
}
