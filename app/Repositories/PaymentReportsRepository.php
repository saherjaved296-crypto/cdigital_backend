<?php

namespace App\Repositories;

use App\Models\OtherBankPayment;
use App\Models\PaymentReports;
use App\Repositories\Interfaces\PaymentReportsRepositoryInterface;

class PaymentReportsRepository implements PaymentReportsRepositoryInterface
{
    protected $model;

    public function __construct(OtherBankPayment $model)
    {
        $this->model = $model;
    }

    public function obpBatchPrinting(array $data)
    {
        return $this->model
            ->whereBetween('id', [$data['from_obp_id'], $data['to_obp_id']])
            ->with([
                'otherBankReceiptItems.account',
                'bankAccount',
                'createdBy',
                'approvedBy', 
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
