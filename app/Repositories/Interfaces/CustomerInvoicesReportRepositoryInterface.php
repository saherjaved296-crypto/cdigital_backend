<?php

namespace App\Repositories\Interfaces;

interface CustomerInvoicesReportRepositoryInterface
{
    public function overdueInvoices(array $data);
    public function overdueCreditLimitInvoices(array $data);
}
