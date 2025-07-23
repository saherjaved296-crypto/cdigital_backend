<?php

namespace App\Repositories;

use App\Models\EmployeeAllowance;
use App\Repositories\Interfaces\EmployeeAllowanceRepositoryInterface;

class EmployeeAllowanceRepository implements EmployeeAllowanceRepositoryInterface
{
    protected $model;

    public function __construct(EmployeeAllowance $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        // return ($search);
        $status =  request()->get('status', '');
        return $this->model
            ->CompanyFilter()
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return [
                'success' => true,
                'data' =>$this->model->findOrFail($id)
            ];
    }

    public function create(array $data)
    {
        try {
            $allowance = $this->model->create([
                'company_id' => auth()->user()->company_id,
                'frequancy_id' => $data['frequancy_id'],
                'code' => $data['code'],
                'name' => $data['name'],
                'type' => $data['type'],
                'amount_type' => $data['amount_type'],
                'percentage' => $data['percentage'],
                'fixed' => $data['fixed'],
                'total_amount' => $data['total_amount'],
                'max_amount' => $data['max_amount'],
                'min_amount' => $data['min_amount'],
                'salary_limit' => $data['salary_limit'],
                'age_limit' => $data['age_limit'],
                'amount_based_on' => $data['amount_based_on'],
            ]);

            return [
                'success' => true,
                'data' => $allowance,
            ];
        } catch (\Throwable $th) {
            return [
                'success' => false,
                'message' => $th->getMessage(),
            ];
        }
    }

    public function update($id, array $data)
    {
        $allowance = $this->model->findOrFail($id);

         try {
            $allowance->update([
                'frequancy_id' => $data['frequancy_id'],
                'code' => $data['code'],
                'name' => $data['name'],
                'type' => $data['type'],
                'amount_type' => $data['amount_type'],
                'percentage' => $data['percentage'],
                'fixed' => $data['fixed'],
                'total_amount' => $data['total_amount'],
                'max_amount' => $data['max_amount'],
                'min_amount' => $data['min_amount'],
                'salary_limit' => $data['salary_limit'],
                'age_limit' => $data['age_limit'],
                'amount_based_on' => $data['amount_based_on'],
            ]);

            return [
                'success' => true,
                'data' => $allowance,
            ];
        } catch (\Throwable $th) {
            return [
                'success' => false,
                'message' => $th->getMessage(),
            ];
        }
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
