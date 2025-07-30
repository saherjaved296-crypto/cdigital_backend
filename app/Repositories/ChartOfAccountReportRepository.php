<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use App\Models\ChartOfAccountReport;
use App\Repositories\Interfaces\ChartOfAccountReportRepositoryInterface;

class ChartOfAccountReportRepository implements ChartOfAccountReportRepositoryInterface
{
    protected $model;

    public function __construct(ChartOfAccount $model)
    {
        $this->model = $model;
    }

    public function all(array $data)
    {
        $accountType = $data['type'] == 'CREDITOR' ? 'PAYABLE_ACCOUNT' : 'RECEIVABLE_ACCOUNT';

        $chartofaccountreport = ChartOfAccount::CompanyFilter()->with('createdBy')
            ->where('account_type', $accountType)->get();
        return $chartofaccountreport;
    }
}
