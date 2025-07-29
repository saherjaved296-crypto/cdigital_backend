<?php

namespace App\Repositories;

use App\Models\JournalVoucher;
use App\Models\JvReports;
use App\Repositories\Interfaces\JvReportsRepositoryInterface;

class JvReportsRepository implements JvReportsRepositoryInterface
{
    protected $model;

    public function __construct(JournalVoucher $model)
    {
        $this->model = $model;
    }

    public function jvBatchPrinting(array $data)
    {
        return $this->model
            ->whereBetween('id', [$data['from_jv_id'], $data['to_jv_id']])
            ->with([
                'journalVoucherItems.chartOfAccount',
                'createdBy',
                'approvedBy'
            ])
            ->get();
    }

    public function all()
    {
        return $this->model->all();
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
