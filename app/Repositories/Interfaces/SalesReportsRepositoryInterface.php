<?php

namespace App\Repositories\Interfaces;

interface SalesReportsRepositoryInterface
{
    public function salesJournals($modelType,array $data);
    public function siBatchPrinting(array $data);
    public function ccnBatchPrinting(array $data);

}
