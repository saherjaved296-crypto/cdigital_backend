<?php

namespace App\Repositories;

use App\Models\GlobalSetting;
use App\Repositories\Interfaces\GlobalSettingRepositoryInterface;

class GlobalSettingRepository implements GlobalSettingRepositoryInterface
{
    protected $model;

    public function __construct(GlobalSetting $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->first();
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
