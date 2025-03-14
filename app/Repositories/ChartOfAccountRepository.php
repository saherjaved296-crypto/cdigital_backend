<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use App\Repositories\Interfaces\ChartOfAccountRepositoryInterface;

class ChartOfAccountRepository implements ChartOfAccountRepositoryInterface
{
    protected $model;

    public function __construct(ChartOfAccount $model)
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
    public function getParent()
    {
        return $this->model->where('parent_id',null)->get();
    }

    public function create(array $data)
    {
        return $this->model->create([
            'name' => $data['name'],
            'parent_id' => $data['parent_id'],
            'type' => $data['type'],
            'balance' => $data['balance'],
            'description' => $data['description'],
        ]);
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
