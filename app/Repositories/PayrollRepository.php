<?php

namespace App\Repositories;

use App\Models\Allowance;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollItem;
use App\Repositories\Interfaces\PayrollRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PayrollRepository implements PayrollRepositoryInterface
{
    protected $model;

    public function __construct(Payroll $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        $status = request()->get('status', '');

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
        // Get List of Allowances
        $allowances = Allowance::whereType('ALLOWANCE')->whereHas('employeeAllowances')->select('id', 'name', 'code')->get();
        $deductions = Allowance::whereType('DEDUCTION')->whereHas('employeeAllowances')->select('id', 'name', 'code')->get();

        $payroll = $this->model->with([
            'company',
            'department',
            'payrollItems.employee.employeeDetail.jobTitle',
        ])->findOrFail($id);

        $payroll_items = null;
        foreach ($payroll->payrollItems as $payroll_item) {

            $payroll_items[] = [
                'id' => null,
                'employee_name' => $payroll_item->employee->name,
                'designation' => $payroll_item->employee->employeeDetail->jobTitle->name,
                ...$payroll_item->toArray(),
            ];
        }

        return [
            'success' => true,
            'payroll' => [
                'department_id' => $payroll->department_id,
                'period' => $payroll->period,
                'date' => $payroll->date,
                'payroll_items' => $payroll_items,
            ],
            'allowance_headings' => $allowances,
            'deduction_headings' => $deductions,
        ];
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
            if (! empty($data['payroll'])) {
                foreach ($data['payroll']['payroll_items'] as $item) {
                    PayrollItem::create([
                        'payroll_id' => $payroll->id,
                        'employee_id' => $item['employee_id'],
                        'basic_pay' => $item['basic_pay'],
                        'imprest' => $item['imprest'],
                        'advance' => $item['advance'],
                        'tax' => $item['tax'],
                        'other' => $item['other'],
                        'leave_without_pay_days' => $item['leave_without_pay_days'],
                        'leave_without_pay_amount' => $item['leave_without_pay_amount'],
                        'allowances' => $item['allowances'],
                        'allowances_other' => $item['allowances_other'],
                        'deductions' => $item['deductions'],
                        'contributions' => $item['contributions'] ?? 0,
                        'allowances_json' => $item['allowances_json'] ?? [],
                        'deductions_json' => $item['deductions_json'] ?? [],
                        'overtime' => $item['overtime'],
                        'gross_salary' => $item['gross_salary'],
                        'net_salary' => $item['net_salary'],
                        'net_pay' => $item['net_pay'],
                        'created_by_id' => Auth::id(),
                        'updated_by_id' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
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
        Log::info($data['payroll']['payroll_items']);
        try {
            DB::beginTransaction();

            $payroll->update([
                'department_id' => $data['department_id'],
                'period' => $data['period'],
                'date' => formatDateYmd($data['date'] ?? now()),
                'updated_by_id' => Auth::id(),
                'updated_at' => now(),
            ]);

            $payroll_items = $data['payroll']['payroll_items'];

            foreach ($payroll_items as $item) {
                PayrollItem::updateOrCreate([
                    'payroll_id' => $item['payroll_id'],
                    'employee_id' => $item['employee_id'],
                ], [
                    'payroll_id' => $id,
                    'employee_id' => $item['employee_id'],
                    'basic_pay' => $item['basic_pay'],
                    'imprest' => $item['imprest'],
                    'advance' => $item['advance'],
                    'tax' => $item['tax'],
                    'other' => $item['other'],
                    'leave_without_pay_days' => $item['leave_without_pay_days'],
                    'leave_without_pay_amount' => $item['leave_without_pay_amount'],
                    'allowances' => $item['allowances'],
                    'allowances_other' => $item['allowances_other'],
                    'deductions' => $item['deductions'],
                    'contributions' => $item['contributions'],
                    'allowances_json' => $item['allowances_json'] ?? [],
                    'deductions_json' => $item['deductions_json'] ?? [],
                    'overtime' => $item['overtime'],
                    'gross_salary' => $item['gross_salary'],
                    'net_salary' => $item['net_salary'],
                    'net_pay' => $item['net_pay'],
                    'created_by_id' => Auth::id(),
                    'updated_by_id' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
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

        // Get List of Allowances
        $allowances = Allowance::whereType('ALLOWANCE')->whereHas('employeeAllowances')->select('id', 'name', 'code')->get();
        $deductions = Allowance::whereType('DEDUCTION')->whereHas('employeeAllowances')->select('id', 'name', 'code')->get();

        if ($payroll) {
            return [
                'success' => false,
                'message' => 'Payroll already exists',
            ];
        }

        $employees = Employee::whereHas('employeeDetail', function ($query) {
            $query->where('department_id', request('department_id'));
        })->with([
            'employeeDetail.jobTitle',
            'employeeDetail.department',
            'employeeAllowances.allowanceDetail',
            'employeeDeductions.allowanceDetail',
        ])->get();

        $payroll_items = [];
        foreach ($employees as $employee) {
            $gross_salary = $employee->employeeDetail->basic_pay + $employee->employeeAllowances->sum('allowance_amount');
            $net_payable = $net_salary = $gross_salary - $employee->employeeDeductions->sum('allowance_amount');

            $payroll_items[] = [
                'id' => null,
                'employee_name' => $employee->name,
                'designation' => $employee->employeeDetail->jobTitle->name,
                'payroll_id' => null,
                'employee_id' => $employee->id,
                'basic_pay' => $employee->employeeDetail->basic_pay,
                'imprest' => 0,
                'advance' => 0,
                'tax' => 0,
                'other' => 0,
                'overtime' => 0,
                'leave_without_pay_days' => 0,
                'leave_without_pay_amount' => 0,
                'allowances' => $employee->employeeAllowances->sum('allowance_amount'),
                'allowances_other' => 0,
                'allowances_json' => $employee->employeeAllowances,
                'deductions' => $employee->employeeDeductions->sum('allowance_amount'),
                'deductions_json' => $employee->employeeDeductions,
                'contributions' => 0,
                'gross_salary' => $gross_salary,
                'net_salary' => $gross_salary - $employee->employeeDeductions->sum('allowance_amount'),
                'over_time' => 0,
                'net_pay' => $net_payable,
            ];
        }

        return [
            'success' => true,
            'data' => [
                'employees_list' => $employees,
                'allowance_headings' => $allowances,
                'deduction_headings' => $deductions,
                'payroll' => [
                    'company_id' => null,
                    'department_id' => request('department_id'),
                    'period' => request('period'),
                    'date' => null,
                    'payroll_items' => $payroll_items,
                ],
            ],
        ];
    }
}
