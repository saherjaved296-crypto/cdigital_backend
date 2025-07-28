<?php

namespace App\Repositories;

use App\Models\Demography;
use App\Repositories\Interfaces\DemographyRepositoryInterface;

class DemographyRepository implements DemographyRepositoryInterface
{
    protected $model;

    public function __construct(Demography $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->latest()->all();
    }
    public function getType($type,$id=null){
        // return $type;
        if (!empty($id)) {
            return $this->model->where([
                 'type'=>$type,
                 'parent_id'=>$id,
            ])->get();
        }
        return $this->model->where('type', $type)->get();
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
