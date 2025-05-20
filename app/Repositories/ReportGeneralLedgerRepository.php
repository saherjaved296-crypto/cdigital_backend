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
        // dd($data);
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $reportGeneralLedger =  $this->model::with('transaction.company')
        ->when(isset($data['account']), function ($q) use ($data) {
          $q->where('chart_of_account_id', $data['account']);
        })
         ->when(isset($data['from_date']) && isset($data['to_date']), function ($q) use ($data) {
            $q->whereHas('transaction', function ($query) use ($data) {
                $query->whereBetween('date', [ formatDateYmd($data['from_date']),  formatDateYmd($data['to_date'])]);
            });
        })
        ->paginate($row)->appends(request()->query());
       

        return $reportGeneralLedger;
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $model->update($data);
        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
