<?php

namespace App\Repositories;

use App\Models\EmployeeDetail;
use Illuminate\Support\Facades\DB;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\EmployeeDetailRepositoryInterface;

class EmployeeDetailRepository implements EmployeeDetailRepositoryInterface
{
    protected $model;

    public function __construct(EmployeeDetail $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '', $employee_id)
    {
        $status =  request()->get('status', '');
        return $this->model->where('employee_id', $employee_id)
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()->paginate($itemsPerPage);
    }

    public function find($employee_id)
    {
        return $this->model->where('employee_id', $employee_id)->first();
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();

            $employee = $this->model->create([
                'employee_id'         => $data['employee_id'],
                'job_title_id'       => $data['job_title_id'],
                'department_id'      => $data['department_id'],
                'basic_pay'          => $data['basic_pay'],
                'gross_pay'          => $data['gross_pay'],
                'joining_date'       => formatDateYmd($data['joining_date']),
                'account_code'       => $data['account_code'],
                'bank_account_code'  => $data['bank_account_code'],
                'bank_account_title' => $data['bank_account_title'],
                'check_in_time'      => $data['check_in_time'],
                'working_hours'      => $data['working_hours'],
                'impresed_account'   => $data['impresed_account'],
                'adv_account'        => $data['adv_account'],
                'eobi_number'        => $data['eobi_number'],
                'ss_number'          => $data['ss_number'],
                'created_by_id'      => Auth::id(),
                'updated_by_id'      => Auth::id(),
            ]);

            DB::commit();

            return [
                'success' => true,
                'data'    => $employee,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }


    public function update($employee_id, array $data)
    {
        DB::beginTransaction();

        try {
            $employee = $this->model->updateOrCreate(
                ['employee_id' => $employee_id],
                [
                    'job_title_id'       => $data['job_title_id'],
                    'department_id'      => $data['department_id'],
                    'basic_pay'          => $data['basic_pay'],
                    'gross_pay'          => $data['gross_pay'],
                    'joining_date'       => formatDateYmd($data['joining_date']),
                    'account_code'       => $data['account_code'],
                    'bank_account_code'  => $data['bank_account_code'],
                    'bank_account_title' => $data['bank_account_title'],
                    'check_in_time'      => $data['check_in_time'],
                    'working_hours'      => $data['working_hours'],
                    'impresed_account'   => $data['impresed_account'],
                    'adv_account'        => $data['adv_account'],
                    'eobi_number'        => $data['eobi_number'],
                    'ss_number'          => $data['ss_number'],
                    'created_by_id'      => Auth::id(),
                    'updated_by_id'      => Auth::id(),
                ]
            );

            DB::commit();
            return $employee;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }



    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
