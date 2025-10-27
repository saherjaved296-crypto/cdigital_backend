<?php

namespace App\Repositories;

use App\Models\Transaction;
use App\Models\ChartOfAccount;
use App\Models\TransactionDetail;
use App\Repositories\Interfaces\ReportGeneralLedgerRepositoryInterface;

class ReportGeneralLedgerRepository implements ReportGeneralLedgerRepositoryInterface
{
    protected $model;

    public function __construct(TransactionDetail $model)
    {
        $this->model = $model;
    }

    public function all(array $data)
    {

        $reportGeneralLedger = ChartOfAccount::when(isset($data['account_id']), function ($q) use ($data) {
                $q->where('parent_id', $data['account_id']);
            })
            ->whereHas('transactionDetails', function ($query) use ($data) {
                $query->whereHas('transaction', function ($query) use ($data) {
                    $perdiodFilter = periodFilter($data);
                    $perdiodFilter($query);
                });
            })
            ->with('transactionDetails', function ($query) use ($data) {
                $query->whereHas('transaction', function ($query) use ($data) {
                    $perdiodFilter = periodFilter($data);
                    $perdiodFilter($query);
                })->with('transaction')
                    ->orderBy(
                        Transaction::select('date')
                            ->whereColumn('transactions.id', 'transaction_details.transaction_id')
                    );
            })->get();

        return $reportGeneralLedger;
    }

    public function subSidiaryLedger(array $data)
    {

        $reportGeneralLedger =  $this->model::with('transaction')
            ->when(isset($data['account_id']), function ($q) use ($data) {
                $q->where('chart_of_account_id', $data['account_id']);
            })->whereHas('transaction', function ($query) use ($data) {
                $perdiodFilter = periodFilter($data);
                $perdiodFilter($query);
            })
            ->get();

        return $reportGeneralLedger;
    }
}
