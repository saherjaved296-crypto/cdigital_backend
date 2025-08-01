<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use App\Models\ChartOfAccountReport;
use App\Http\Resources\ChartOfAccountResource;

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

     // New method with dynamic filters
    public function filtered(?string $accountType = null)
    {
        $accounts = $this->model->CompanyFilter()
            ->with(['accountCategory', 'createdBy']) // Ensure relationships are eager-loaded
            ->where('type', 'DETAIL')
            ->when(request()->has('nature'), function ($query) {
                $nature = request()->string('nature');
                if ($nature !== 'ALL') {
                    $query->where('account_nature', $nature);
                }
            })
            ->get();

        return ChartOfAccountResource::collection($accounts);
    }

}
