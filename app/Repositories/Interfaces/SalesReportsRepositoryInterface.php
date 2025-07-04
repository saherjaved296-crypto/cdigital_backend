<?php

namespace App\Repositories\Interfaces;

interface SalesReportsRepositoryInterface
{
    public function salesJournals($modelType,array $data);
}
