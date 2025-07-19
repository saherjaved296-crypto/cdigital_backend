<?php

namespace App\Repositories;

use App\Models\EmployeeEducation;
use Illuminate\Support\Facades\DB;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\EmployeeEducationRepositoryInterface;

class EmployeeEducationRepository implements EmployeeEducationRepositoryInterface
{
    protected $model;

    public function __construct(EmployeeEducation $model)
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
            ->with('attachment', 'educationLevel')->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with('attachment')->findOrFail($id);
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();

            $education = $this->model->create([
                'employee_id'         => $data['employee_id'],
                'education_level_id'  => $data['education_level_id'],
                'from_date'           => formatDateYmd($data['from_date']),
                'to_date'             => formatDateYmd($data['to_date']),
                'institute_name'      => $data['institute_name'],
                'institute_address'   => $data['institute_address'],
                'institute_city'      => $data['institute_city'],
                'description'         => $data['description'],
                'cgpa'                => $data['cgpa'],
                'percentage'          => $data['percentage'],
                'created_by_id'       => Auth::id(),
                'updated_by_id'       => Auth::id(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'employee/education');

                $education->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            DB::commit();

            return [
                'success' => true,
                'data'    => $education,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }


    public function update($id, array $data)
    {
        $education = $this->model->findOrFail($id);

        DB::beginTransaction();

        try {
            $education->update([
                'education_level_id'  => $data['education_level_id'],
                'from_date'           => formatDateYmd($data['from_date']),
                'to_date'             => formatDateYmd($data['to_date']),
                'institute_name'      => $data['institute_name'],
                'institute_address'   => $data['institute_address'],
                'institute_city'      => $data['institute_city'],
                'description'         => $data['description'],
                'cgpa'                => $data['cgpa'],
                'percentage'          => $data['percentage'],
                'updated_by_id'       => Auth::id(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'employee/education');

                if ($education->attachment) {
                    $education->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    $education->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            DB::commit();

            return [
                'success' => true,
                'data'    => $education,
            ];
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
