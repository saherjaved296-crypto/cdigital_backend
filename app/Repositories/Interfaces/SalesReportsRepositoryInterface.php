<?php

namespace App\Repositories\Interfaces;

interface SalesReportsRepositoryInterface
{
    public function salesJournalsReports($modelType,array $data);
}
