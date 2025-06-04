<?php

namespace App\Repositories\Interfaces;

interface BankReconciliationRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function ValidateChequeNumber($bank_account_id  );
}
