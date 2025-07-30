<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use Illuminate\Support\Facades\Log;
use App\Models\ReportCompleteTrialBalance;
use App\Repositories\Interfaces\ReportCompleteTrialBalanceRepositoryInterface;

class ReportCompleteTrialBalanceRepository implements ReportCompleteTrialBalanceRepositoryInterface
{
    protected $model;

    public function __construct(ChartOfAccount $model)
    {
        $this->model = $model;
    }

    public function all(array $data)
    {

        $chart_accounts = ChartOfAccount::CompanyFilter()
            ->whereHas('childAccounts', function ($q) {
                $q->where('type', 'DETAIL');
            })
            ->with(['childAccounts' => function ($q) use ($data) {
                $q->where('type', 'DETAIL')
                    ->whereHas('transactionDetails.transaction', function ($q) use ($data) {
                        $periodFilter = periodFilter($data);
                        $periodFilter($q);
                    })
                    ->withSum(['transactionDetails as debit' => function ($q) {
                        $q->where('type', 'DEBIT');
                    }], 'amount')
                    ->withSum(['transactionDetails as credit' => function ($q) {
                        $q->where('type', 'CREDIT');
                    }], 'amount')
                    ->selectSub(function ($query) {
                        $query->selectRaw('COALESCE(SUM(CASE WHEN type = "DEBIT" THEN amount ELSE -amount END), 0)')
                            ->from('transaction_details')
                            ->whereColumn('chart_of_account_id', 'chart_of_accounts.id');
                    }, 'balance');
            }])
            ->get()->map(function ($account) {
                $balance = $account->childAccounts->sum('balance');
              
                    return (object)[
                        'name' => $account->name,
                        'account_id' => $account->id,
                        'account_number' => $account->account_number,
                        // Have to be removed after testing child accounts
                        'reportGeneralLedger' => $account->childAccounts,
                        'balance' => $balance,
                    ];
                
            })->filter(function ($account) {
                return $account->reportGeneralLedger->isNotEmpty();
            })->values();


        return $chart_accounts;
    }
}
