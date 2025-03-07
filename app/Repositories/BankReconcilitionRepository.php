<?php

namespace App\Repositories;

use App\Models\BankReconcilition;
use App\Repositories\Interfaces\BankReconcilitionRepositoryInterface;

class BankReconcilitionRepository implements BankReconcilitionRepositoryInterface
{
    protected $model;

    public function __construct(BankReconcilition $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $bank_reconcilation =  $this->model::with('bank_reconcilation_payments')->filter(request(['search']))->paginate($row)->appends(request()->query());
       
        return $bank_reconcilation;
    }

    public function find($id)
    {
        if (!$this->model) {
            throw new \Exception('Model is not initialized.');
        }
        
        return $this->model->with('bank_reconcilation_payments')->findOrFail($id);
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
        $model->bank_reconcilation_payments()->delete();
        return $model;
    }
}
