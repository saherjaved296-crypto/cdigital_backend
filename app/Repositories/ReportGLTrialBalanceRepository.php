<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use App\Models\TransactionDetail;
use App\Repositories\Interfaces\ReportGLTrialBalanceRepositoryInterface;

class ReportGLTrialBalanceRepository implements ReportGLTrialBalanceRepositoryInterface
{
    protected $model;

    public function __construct(TransactionDetail $model)
    {
        $this->model = $model;
    }

    public function all(array $data)
    {
        $childs = ChartOfAccount::CompanyFilter()
            ->where('type', 'DETAIL')
            ->when(isset($data['account_id']), function ($query) use ($data) {
                $query->where('parent_id', $data['account_id']);
            })
            ->pluck('id')
            ->toArray();
            return $childs;
        $reportGeneralLedger =  $this->model::with('transaction')
        ->when(isset($data['account_id']), function ($q) use ($data) {
          $q->whereIn('chart_of_account_id', $data['account_id']);
        })
         ->when(isset($data['from_date']) && isset($data['to_date']), function ($q) use ($data) {
            $q->whereHas('transaction', function ($query) use ($data) {
                $query->whereBetween('date', [ formatDateYmd($data['from_date']),  formatDateYmd($data['to_date'])]);
            });
        })
        ->get();

         return $reportGeneralLedger;
    }

    
}
