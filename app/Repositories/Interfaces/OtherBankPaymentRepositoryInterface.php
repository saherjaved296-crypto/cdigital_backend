<?php

namespace App\Repositories\Interfaces;

interface OtherBankPaymentRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function updateOtherBankPaymentStatus($id,$status);
    public function delete($id);
    public function getOtherBankPayments();
}
