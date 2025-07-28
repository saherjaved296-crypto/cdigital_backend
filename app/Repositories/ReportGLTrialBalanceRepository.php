<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use App\Models\TransactionDetail;
use App\Repositories\Interfaces\ReportGLTrialBalanceRepositoryInterface;

class ReportGLTrialBalanceRepository implements ReportGLTrialBalanceRepositoryInterface
{
    protected $model;

    public function __construct(ChartOfAccount $model)
    {
        $this->model = $model;
    }

    public function all(array $data)
    {
            $childs = ChartOfAccount::CompanyFilter()->where('type', 'DETAIL')
                ->when(isset($data['account_id']), function ($query) use ($data) {
                    $query->where('parent_id', $data['account_id']);
                })
                ->pluck('id')
                ->toArray();
                // return $childs;
           $reportGeneralLedger =  $this->model::
            when(isset($data['account_id']), function ($q) use ($childs) {
                $q->whereIn('id', $childs);
            })->when(request()->has('type') ,function ($q) use ($data) {
                $q->whereHas('transactionDetails', function ($query) use ($data) {
                    $query->whereHas('transaction', function ($query) use ($data) {
                            $perdiodFilter = periodFilter($data);
                            $perdiodFilter($query);
                        });
                })->withSum(['transactionDetails as debit'=> function ($query) {
                    $query->where('type', 'DEBIT');
                }],'amount')->withSum(['transactionDetails as credit'=> function ($query) {
                    $query->where('type', 'CREDIT');
                }],'amount')
                 ->selectSub(function($query) {
                        $query->selectRaw('COALESCE(SUM(CASE WHEN type = "DEBIT" THEN amount ELSE -amount END), 0)')
                            ->from('transaction_details')
                            ->whereColumn('chart_of_account_id', 'chart_of_accounts.id');
                    }, 'balance')->having('balance', '!=', 0);
            
            })
           
            ->get();
         return $reportGeneralLedger;
    }

    
}
