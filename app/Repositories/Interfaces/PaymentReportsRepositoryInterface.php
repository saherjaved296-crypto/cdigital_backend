<?php

namespace App\Repositories\Interfaces;

interface PaymentReportsRepositoryInterface
{
    public function payment_report_bank_wise(array $data);
}
