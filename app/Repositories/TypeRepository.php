<?php

namespace App\Repositories;

use App\Models\Type;
use App\Repositories\Interfaces\TypeRepositoryInterface;

class TypeRepository implements TypeRepositoryInterface
{
    protected $model;

    public function __construct(Type $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->all();
    }
    public function getChildType($parent_type_name)
    {
        $parent_type = $this->model->where('name', $parent_type_name)->first();
        return $this->model->where('parent_id', $parent_type->id)->get();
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
