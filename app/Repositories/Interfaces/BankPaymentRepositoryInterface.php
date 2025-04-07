<?php

namespace App\Repositories\Interfaces;

interface BankPaymentRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function updateOtherBankPaymentStatus($id,$status);
    public function delete($id);
}
