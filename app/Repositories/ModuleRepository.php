<?php

namespace App\Repositories;

use App\Models\Module;
use Illuminate\Support\Str;
use App\Repositories\Interfaces\ModuleRepositoryInterface;

class ModuleRepository implements ModuleRepositoryInterface
{
    protected $model;

    public function __construct(Module $model)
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
        return $this->model->create([
            "name"=> $data["name"],
            'slug' => Str::slug($data['name']),
        ]);
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $model->update([
            "name"=> $data["name"],
            'slug' => Str::slug($data['name']),
        ]);
        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
