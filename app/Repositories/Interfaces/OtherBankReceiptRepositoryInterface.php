<?php

namespace App\Repositories\Interfaces;

interface OtherBankReceiptRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function updateOtherBankReceiptStatus($id,$status);
    public function delete($id);
    public function getOtherBankReceipts();
}
