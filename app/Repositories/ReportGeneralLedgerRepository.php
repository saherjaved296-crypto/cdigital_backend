<?php

namespace App\Repositories;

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
        $reportGeneralLedger =  $this->model::with('transaction')
        ->when(isset($data['account_id']), function ($q) use ($data) {
          $q->where('chart_of_account_id', $data['account_id']);
        })
         ->when(isset($data['from_date']) && isset($data['to_date']), function ($q) use ($data) {
            $q->whereHas('transaction', function ($query) use ($data) {
                $query->whereBetween('date', [ formatDateYmd($data['from_date']),  formatDateYmd($data['to_date'])]);
            });
        })
        ->get();
       

        return $reportGeneralLedger;
    }

    public function subSidiaryLedger(array $data)
    {

        $reportGeneralLedger =  $this->model::with('transaction')
        ->when(isset($data['account_id']), function ($q) use ($data) {
          $q->where('chart_of_account_id', $data['account_id']);
        })
         ->when(request()->has('type') ,function ($q) use ($data) {
            $q->whereHas('transaction', function ($query) use ($data) {
                $perdiodFilter = periodFilter($data);
                $perdiodFilter($query);
            });
        })
        ->get();

        return $reportGeneralLedger;
    }

    
}
