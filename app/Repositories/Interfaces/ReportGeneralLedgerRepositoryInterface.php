<?php

namespace App\Repositories\Interfaces;

interface ReportGeneralLedgerRepositoryInterface
{
    public function all(array $data);

    public function subSidiaryLedger(array $data);
}
