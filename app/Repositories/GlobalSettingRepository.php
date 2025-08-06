<?php

namespace App\Repositories;

use App\Models\GlobalSetting;
use App\Repositories\Interfaces\GlobalSettingRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class GlobalSettingRepository implements GlobalSettingRepositoryInterface
{
    protected $model;

    public function __construct(GlobalSetting $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        $authUser = Auth::user();
        // return $authUser;
        return $this->model->where('company_id', $authUser->company_id)->first();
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

    public function getRecords(array $data)
    {
        // return $data;
        $modelName = $data['model_name'];
        $modelClass = "App\\Models\\{$modelName}";

        if (!class_exists($modelClass)) {
            return [
                'success' => false,
                'message' => 'Model not found.'
            ];
        }

        $records = $modelClass::CompanyFilter()->where('status', 'POSTED')->get();

        return [
            'success' => true,
            'data' => $records,
        ];
    }
}
