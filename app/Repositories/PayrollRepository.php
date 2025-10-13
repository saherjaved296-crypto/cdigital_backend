<?php

namespace App\Repositories;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollItem;
use App\Models\PettyCashItem;
use Illuminate\Support\Facades\DB;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\PayrollRepositoryInterface;

class PayrollRepository implements PayrollRepositoryInterface
{
    protected $model;

    public function __construct(Payroll $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        $status =  request()->get('status', '');
        return $this->model
            ->CompanyFilter()
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->with('reason')->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with('company', 'department', 'payrollItems.employee.employeeDetail.jobTitle', 'payrollItems.employee.employeeDetail.department', 'payrollItems.employee.employeeAllowances.allowanceDetail', 'payrollItems.employee.employeeDeductions.allowanceDetail')->findOrFail($id);
    }

    public function create(array $data)
    {
        $code_response = generateCode('payrolls', 'PAYROLL');

        try {
            DB::beginTransaction();

            $payroll = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'department_id' => $data['department_id'],
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'period' => $data['period'],
                'date' => formatDateYmd($data['date'] ?? now()),
                'status' => 'PENDING',
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $items = [];

            if (!empty($data['employees'])) {
                foreach ($data['employees'] as $item) {
                    $items[] = [
                        'payroll_id' => $payroll->id,
                        'employee_id' => $item['employee_id'],
                        'basic_pay' => $item['basic_pay'],
                        'imprest' => $item['imprest'],
                        'advance' => $item['advance'],
                        'tax' => $item['tax'],
                        'other' => $item['other'],
                        'leave_without_pay_days' => $item['leave_without_pay_days'],
                        'leave_without_pay_amount' => $item['leave_without_pay_amount'],
                        'allowances' => $item['total_allowances_amount'],
                        'deductions' => $item['total_deductions_amount'],
                        'contributions' => $item['contributions'] ?? 0,
                        'created_by_id' => Auth::id(),
                        'updated_by_id' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                PayrollItem::insert($items);
            }

            DB::commit();
            return $payroll;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }


    public function update($id, array $data)
    {

        $payroll = $this->model->findOrFail($id);

        try {
            DB::beginTransaction();

            $payroll->update([
                'department_id' => $data['department_id'],
                'period' => $data['period'],
                'date' => formatDateYmd($data['date'] ?? now()),
                'updated_by_id' => Auth::id(),
                'updated_at' => now(),
            ]);

            if (!empty($data['employees'])) {
                PayrollItem::where('payroll_id', $id)->delete();

                $items = [];

                foreach ($data['employees'] as $item) {
                    $items[] = [
                        'payroll_id' => $id,
                        'employee_id' => $item['employee_id'],
                        'basic_pay' => $item['basic_pay'],
                        'imprest' => $item['imprest'],
                        'advance' => $item['advance'],
                        'tax' => $item['tax'],
                        'other' => $item['other'],
                        'leave_without_pay_days' => $item['leave_without_pay_days'],
                        'leave_without_pay_amount' => $item['leave_without_pay_amount'],
                        'allowances' => $item['total_allowances_amount'],
                        'deductions' => $item['total_deductions_amount'],
                        'contributions' => $item['contributions'],
                        'created_by_id' => Auth::id(),
                        'updated_by_id' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                PayrollItem::insert($items);
            }

            DB::commit();
            return $payroll;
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

    public function calculatePayroll()
    {
        $payroll = $this->model->where('period', request('period'))
        ->where('department_id', request('department_id'))
        ->first();

        if ($payroll) {
            return [
                'success' => false,
                'message' => 'Payroll already exists'
            ];
        }

        $employees = Employee::whereHas('employeeDetail', function ($query) {
            $query->where('department_id', request('department_id'));
        })->with('employeeDetail.jobTitle', 'employeeDetail.department', 'employeeAllowances.allowanceDetail', 'employeeDeductions.allowanceDetail')->get();

        return [
            'success' => true,
            'data' => $employees
        ];
    }
}
