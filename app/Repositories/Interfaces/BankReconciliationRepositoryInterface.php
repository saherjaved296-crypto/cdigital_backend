<?php

namespace App\Repositories\Interfaces;

interface BankReconciliationRepositoryInterface
{
    public function all();
    public function update(array $data);
    public function ValidateChequeNumber($bank_account_id  );
    public function getBankCheques($type);
    public function getBankAccountBalance($bankAccountId);
    public function getBankStatement($bankAccountId, $data);
}
