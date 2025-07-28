<?php

namespace App\Repositories\Interfaces;

interface PaymentReportsRepositoryInterface
{
    public function payment_report_bank_wise(array $data);

    public function payment_report_supplier_wise(array $data);

    public function paymentJournals($modelType,array $data);
}
