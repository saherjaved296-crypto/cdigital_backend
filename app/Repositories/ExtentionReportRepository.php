<?php

namespace App\Repositories;

use App\Models\Extensionable;
use App\Repositories\Interfaces\ExtentionReportRepositoryInterface;

class ExtentionReportRepository implements ExtentionReportRepositoryInterface
{
    protected $model;

    public function __construct(Extensionable $model)
    {
        $this->model = $model;
    }

    public function all($data)
    {
         $periodFilter = periodFilter($data); 
        $projectExpense = Extensionable::where('extension_id', $data['extention_id'])
            ->where($periodFilter) 
            ->with(['extensionable.voucher'])->get();

        return $projectExpense;
    }
}
