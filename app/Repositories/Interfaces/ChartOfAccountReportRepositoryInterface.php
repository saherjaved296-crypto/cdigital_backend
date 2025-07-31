<?php

namespace App\Repositories\Interfaces;

interface ChartOfAccountReportRepositoryInterface
{
    public function all(array $data);
    public function filtered(?string $accountType = null);
}
