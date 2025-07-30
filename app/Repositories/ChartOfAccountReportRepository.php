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

        $query = ChartOfAccount::CompanyFilter()
            ->where('account_type', $accountType);
        $chartOfAccountReport = $query->get();

        $transformed = $chartOfAccountReport->map(function ($account) {
            return [
                'account_number' => $account->account_number,
                'name' => $account->name,
                'status' => $account->status == 1 ? 'ACTIVE' : 'INACTIVE',
                'open_date' => $account->created_at->format('Y-m-d'),
                'opened_by' =>$account->created_by_id->name ?? 'Unknown',
            ];
        });

        return $transformed;
        // return $chartOfAccountReport;
    }
}
