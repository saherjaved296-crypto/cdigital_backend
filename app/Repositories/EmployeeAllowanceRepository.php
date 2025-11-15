<?php

namespace App\Repositories;

use App\Models\Allowance;
use App\Models\EmployeeAllowance;
use App\Models\EmployeeDetail;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\EmployeeAllowanceRepositoryInterface;

class EmployeeAllowanceRepository implements EmployeeAllowanceRepositoryInterface
{
    protected $model;

    public function __construct(EmployeeAllowance $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        $allowances = Allowance::CompanyFilter()->withCount(['employeeAllowances as is_selected' =>function($query){
            $query->where('employee_id', request()->employee_id);
        }])->get();

        return $allowances;
        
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
            $this->model->where('employee_id', $data['employee_id'])->forceDelete();
            $allowances = [];
            $total_allowance = 0;
            foreach ($data['allowances'] as $allowance) {
              
                if($allowance['is_selected'] == false) {
                    continue;
                }
                  $total_allowance += $allowance['allowance_amount'];
               $allowances[] = [
                    'employee_id' => $data['employee_id'],
                    'allowance_id' => $allowance['allowance_id'],
                    'allowance_amount' => $allowance['allowance_amount'],
                    'created_by_id' => Auth::id(),
                    'updated_by_id' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            $allowance = $this->model->insert($allowances);

            $employee_details = EmployeeDetail::where('employee_id', $data['employee_id'])->first();
            $employee_details->total_allowance = $total_allowance;
            $employee_details->gross_pay = $total_allowance + $employee_details->basic_pay;
            $employee_details->update();

            return [
                'success' => true,
                'data' => null,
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
