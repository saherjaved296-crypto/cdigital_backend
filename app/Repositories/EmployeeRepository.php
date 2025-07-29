<?php

namespace App\Repositories;

use App\Models\Employee;
use App\Models\EmployeeDeficiency;
use App\Models\EmployeeSeriousIllness;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Services\Base64FileUploader;
use App\Repositories\Interfaces\EmployeeRepositoryInterface;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    protected $model;

    public function __construct(Employee $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        $status =  request()->get('status', '');
        return $this->model->CompanyFilter()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->with('attachment')->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with('attachment', 'deficiencies.deficiency', 'illnesses.illness', 'employeeDetail.jobTitle', 'employeeDetail.department', 'employeeEducation.educationLevel', 'referedBy', 'maritalStatus', 'withLiving')->findOrFail($id);
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();

            $employee = $this->model->create([
                'company_id'         => Auth::user()->company_id,
                'user_id'         => Auth::id(),
                'name'               => $data['name'],
                'father_name'        => $data['father_name'],
                'employment_number'  => $data['employment_number'],
                'cnic'               => $data['cnic'],
                'email'              => $data['email'],
                'phone_number'       => $data['phone_number'],
                'mobile_number'      => $data['mobile_number'],
                'gender'             => $data['gender'],
                'date_of_birth'      => formatDateYmd($data['date_of_birth']),
                'city_of_birth'      => $data['city_of_birth'],
                'religion'           => $data['religion'],
                'website'            => $data['website'],
                'address'            => $data['address'],
                'nationality'        => $data['nationality'],
                'passport_number'    => $data['passport_number'],
                'ntn_number'         => $data['ntn_number'],
                'dependents'         => $data['dependents'],
                'next_of_kin'        => $data['next_of_kin'],
                'hobbies'            => $data['hobbies'],
                'status'             => $data['status'] ?? 'ACTIVE',
                'refered_by_id'      => $data['refered_by_id'],
                'marital_status_id'  => $data['marital_status_id'],
                'with_living_id'     => $data['with_living_id'],
                'created_by_id'      => Auth::id(),
                'updated_by_id'      => Auth::id(),
            ]);

            $deficiencies = [];
            if (!empty($data['deficiency_ids'])) {
                foreach ($data['deficiency_ids'] as $deficiency_id) {
                    $deficiencies[] = [
                        'employee_id' => $employee->id,
                        'deficiency_id' => $deficiency_id,
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
                EmployeeDeficiency::insert($deficiencies);
            }

            $illnesses = [];
            if (!empty($data['illness_ids'])) {
                foreach ($data['illness_ids'] as $illness_id) {
                    $illnesses[] = [
                        'employee_id' => $employee->id,
                        'illness_id' => $illness_id,
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
                EmployeeSeriousIllness::insert($illnesses);
            }

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'employees');

                $employee->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            DB::commit();

            return [
                'success' => true,
                'data' => $employee,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $employee = $this->model->findOrFail($id);

        DB::beginTransaction();

        try {
            $employee->update([
                'company_id'         => Auth::user()->company_id,
                'name'               => $data['name'],
                'father_name'        => $data['father_name'],
                'employment_number'  => $data['employment_number'],
                'cnic'               => $data['cnic'],
                'email'              => $data['email'],
                'phone_number'       => $data['phone_number'],
                'mobile_number'      => $data['mobile_number'],
                'gender'             => $data['gender'],
                'date_of_birth'      => formatDateYmd($data['date_of_birth']),
                'city_of_birth'      => $data['city_of_birth'],
                'religion'           => $data['religion'],
                'website'            => $data['website'],
                'address'            => $data['address'],
                'nationality'        => $data['nationality'],
                'passport_number'    => $data['passport_number'],
                'ntn_number'         => $data['ntn_number'],
                'dependents'         => $data['dependents'],
                'next_of_kin'        => $data['next_of_kin'],
                'hobbies'            => $data['hobbies'],
                'status'             => $data['status'] ?? 'ACTIVE',
                'refered_by_id'      => $data['refered_by_id'],
                'marital_status_id'  => $data['marital_status_id'],
                'with_living_id'     => $data['with_living_id'],
                'updated_by_id'      => Auth::id(),
            ]);

            $deficiencies = [];
            if (!empty($data['deficiency_ids'])) {

                EmployeeDeficiency::where('employee_id', $employee->id)->delete();

                foreach ($data['deficiency_ids'] as $deficiency_id) {
                    $deficiencies[] = [
                        'employee_id' => $employee->id,
                        'deficiency_id' => $deficiency_id,
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
                EmployeeDeficiency::insert($deficiencies);
            }

            $illnesses = [];
            if (!empty($data['illness_ids'])) {

                EmployeeSeriousIllness::where('employee_id', $employee->id)->delete();

                foreach ($data['illness_ids'] as $illness_id) {
                    $illnesses[] = [
                        'employee_id' => $employee->id,
                        'illness_id' => $illness_id,
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
                EmployeeSeriousIllness::insert($illnesses);
            }

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'employees');

                if ($employee->attachment) {
                    $employee->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    $employee->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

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

    public function getEmployees()
    {
        return $this->model->CompanyFilter()
        ->when(request()->has('department_id'), function ($query) {
            $query->whereHas('employeeDetail', function ($subQuery){
                $subQuery->where('department_id', request('department_id'));
            })->with('employeeDetail.jobTitle', 'employeeDetail.department', 'employeeAllowances.allowanceDetail', 'employeeDeductions.allowanceDetail');
        })
        ->get();
    }
}
