<?php

namespace App\Repositories;

use App\Models\PayrollSetting;
use App\Repositories\Interfaces\PayrollSettingRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class PayrollSettingRepository implements PayrollSettingRepositoryInterface
{
    protected $model;

    public function __construct(PayrollSetting $model)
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
        try {
            foreach ($data as $setting) {
                $this->model->updateOrCreate([
                    'id' => $setting['id'],
                    'key' => $setting['key'],
                    'company_id' => $setting['company_id'],
                ], [
                    ...$setting,
                    'updated_by_id' => Auth::id(),
                ]);
            }

            return [
                'success' => true,
                'message' => 'Payroll setting saved successfully',
            ];
        } catch (\Exception $ex) {
            throw $ex;
        }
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
