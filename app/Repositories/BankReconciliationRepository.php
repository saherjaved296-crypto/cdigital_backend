<?php

namespace App\Repositories;

use App\Models\BankCheque;
use App\Models\BankReconciliation;
use App\Repositories\Interfaces\BankReconciliationRepositoryInterface;

class BankReconciliationRepository implements BankReconciliationRepositoryInterface
{
    protected $model;

    public function __construct(BankCheque $model)
    {
        $this->model = $model;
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
    public function ValidateChequeNumber($bank_account_id)
    {
        $model = $this->model->companyFilter()
            ->where('bank_account_id', $bank_account_id)
            ->where('cheque_number',request('cheque_number'))
            ->when(request('cheque_id'), function ($query) {
                return $query->whereNot('id', request('cheque_id'));
            })
            ->first();
        if ($model) {
            return [
                'success' => false,
                'message' => 'Cheque number already exists.'
            ];
        }
         return [
                'success' => true,
                'data' => null,
            ];
    }
}
