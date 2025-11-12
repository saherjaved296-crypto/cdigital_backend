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
                    // ✅ Apply date filter to DEBIT sums
                    ->withSum(['transactionDetails as debit' => function ($q) use ($data) {
                        $q->where('type', 'DEBIT')
                            ->whereHas('transaction', function ($tx) use ($data) {
                                $periodFilter = periodFilter($data);
                                $periodFilter($tx);
                            });
                    }], 'amount')

                    // ✅ Apply date filter to CREDIT sums
                    ->withSum(['transactionDetails as credit' => function ($q) use ($data) {
                        $q->where('type', 'CREDIT')
                            ->whereHas('transaction', function ($tx) use ($data) {
                                $periodFilter = periodFilter($data);
                                $periodFilter($tx);
                            });
                    }], 'amount')

                    // ✅ Apply date filter to balance calculation
                    ->selectSub(function ($query) use ($data) {
                        $query->selectRaw(
                            'COALESCE(SUM(CASE WHEN td.type = "DEBIT" THEN td.amount ELSE -td.amount END), 0)'
                        )
                            ->from('transaction_details as td')
                            ->join('transactions as t', 't.id', '=', 'td.transaction_id')
                            ->whereColumn('td.chart_of_account_id', 'chart_of_accounts.id');

                        // Apply the same date filter
                        $periodFilter = periodFilter($data);
                        $periodFilter($query);
                    }, 'balance');
            }])
            ->get()
            ->map(function ($account) {
                $balance = $account->childAccounts->sum('balance');
                return (object)[
                    'name' => $account->name,
                    'account_id' => $account->id,
                    'account_number' => $account->account_number,
                    'reportGeneralLedger' => $account->childAccounts,
                    'balance' => $balance,
                ];
            })
            ->filter(function ($account) {
                return $account->reportGeneralLedger->isNotEmpty();
            })
            ->values();

        return $chart_accounts;
    }
}
