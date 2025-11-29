<?php

namespace App\Repositories;

use App\Models\Allowance;
use App\Models\ChartOfAccount;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollItem;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Repositories\Interfaces\PayrollRepositoryInterface;
use Exception;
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
                $query->where('code', 'LIKE', "%{$search}%")->orWhere('status', 'LIKE', "%{$search}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->with([
                'reason:id,reasonable_id,reasonable_type,reason',
                'department:id,name',
            ])->latest()->paginate($itemsPerPage);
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
                'company_name' => $payroll->company?->full_name,
                'department' => $payroll->department,
                'code' => $payroll->code,
                'status' => $payroll->status,
                'department_id' => $payroll->department_id,
                'period' => $payroll->period,
                'date' => $payroll->date,
                'payroll_items' => $payroll_items,
                'preparedBy' => $payroll->creator?->name,
                'approvedBy' => $payroll->approvedBy?->name,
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

        if ($payroll) {
            return [
                'success' => false,
                'message' => 'Payroll already exists',
            ];
        }

        // Get List of Allowances
        $allowances = Allowance::whereType('ALLOWANCE')->whereHas('employeeAllowances')->select('id', 'name', 'code')->get();
        $deductions = Allowance::whereType('DEDUCTION')->whereHas('employeeAllowances')->select('id', 'name', 'code')->get();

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
                // 'employees_list' => $employees,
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

    public function post($id)
    {
        try {
            DB::beginTransaction();
            $payroll = $this->model->findOrFail($id);
            if (! $payroll) {
                throw new Exception("No Payroll found with ID  : {$payroll->id}", 422);
            }
            if ($payroll->status == 'POSTED') {
                throw new Exception('Payroll  already posted.', 422);
            }
            $grossSalaryAccount = ChartOfAccount::whereHas('accountCategory', function ($q) {
                $q->whereName('Staff Salary');
            })->first();

            if (! $grossSalaryAccount) {
                throw new Exception('No A/c found to Debit the Gross salary and LWOP.', 422);
            }

            $overtimeAccount = ChartOfAccount::whereHas('accountCategory', function ($q) {
                $q->whereName('Overtime');
            })->first();

            if (! $overtimeAccount) {
                throw new Exception('No A/c found to Debit the Overtime.', 422);
            }

            $incomeTaxAccount = ChartOfAccount::whereHas('accountCategory', function ($q) {
                $q->whereName('Income Tax');
            })->first();

            if (! $incomeTaxAccount) {
                throw new Exception('No A/c found to Credit the Income Tax.', 422);
            }

            // Accumulated deductions of Payroll
            $deductionsAccount = ChartOfAccount::whereHas('accountCategory', function ($q) {
                $q->whereName('Deductions');
            })->first();

            if (! $deductionsAccount) {
                throw new Exception('No A/c found to Credit the Salary deductions', 422);
            }
            // Accumulated Net Pay of Payroll
            $netPayableAccount = ChartOfAccount::whereHas('accountCategory', function ($q) {
                $q->whereName('Net Payable');
            })->first();

            if (! $netPayableAccount) {
                throw new Exception('No A/c found to Credit the Net Payable', 422);
            }

            $payroll->load(['payrollItems.employee.employeeDetail']);

            // Transactions to be debited
            $totalGrossSalary = (float) $payroll->payrollItems->sum('gross_salary') - (float) $payroll->payrollItems->sum('leave_without_pay_amount');
            $totalOvertime = (float) $payroll->payrollItems->sum('overtime');

            // Transactions to be credited
            $totalDeductions = (float) $payroll->payrollItems->sum('deductions') - (float) $payroll->payrollItems->sum('leave_without_pay_amount');
            $totalNetPay = (float) $payroll->payrollItems->sum('net_pay');

            // Rounding float values to two decimal, otherwise comparision may
            // fail sometime due to long percision of float values
            $debits = round($totalGrossSalary + $totalOvertime, 2);
            $credits = round($totalDeductions + $totalNetPay, 2);

            if ($debits !== $credits) {
                throw new Exception('Debit and Credit amounts must be equal.', 422);
            }

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $payroll->id,
                'transactionable_type' => Payroll::class,
                'date' => $payroll->date,
            ]);

            // Payroll -> Gross Salary and Overtime Transactions
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $grossSalaryAccount->id,
                'amount' => $totalGrossSalary,
                'type' => 'DEBIT',
                'description' => 'Accumulated Gross salary of Payroll ID : '.$payroll->id,
                'reference' => $payroll->code,
            ]);
            // Overtime transaction
            if ($totalOvertime > 0) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $overtimeAccount->id,
                    'amount' => $totalOvertime,
                    'type' => 'DEBIT',
                    'description' => 'Accumulated Overtime of Payroll ID : '.$payroll->id,
                    'reference' => $payroll->code,
                ]);
            }

            // Creating transactions for Imprest and Advance of each employee
            $payroll->payrollItems->each(function ($payrollItem) use ($transaction, $payroll) {
                $imprestAmount = (float) $payrollItem->imprest;
                if ($imprestAmount > 0) {
                    $empImprestAccountId = $payrollItem->employee->employeeDetail?->impresed_account;

                    if (empty($empImprestAccountId)) {
                        throw new Exception("No A/c found to Credit the Imprest amount : {$imprestAmount} for Employee : {$payrollItem->employee->name}", 422);
                    } else {
                        TransactionDetail::create([
                            'transaction_id' => $transaction->id,
                            'chart_of_account_id' => $empImprestAccountId,
                            'amount' => $imprestAmount,
                            'type' => 'CREDIT',
                            'description' => "Imprest amount of Payroll ID : {$payroll->id} for Employee Name : {$payrollItem->employee->name}",
                            'reference' => $payroll->code,
                        ]);
                    }
                }
                $advanceAmount = (float) $payrollItem->advance;
                if ($advanceAmount > 0) {
                    $empAdvAccountId = $payrollItem->employee->employeeDetail?->adv_account;

                    if (empty($empAdvAccountId)) {
                        throw new Exception("No A/c found to Credit the Advance amount : {$advanceAmount} for Employee : {$payrollItem->employee->name}", 422);
                    } else {
                        TransactionDetail::create([
                            'transaction_id' => $transaction->id,
                            'chart_of_account_id' => $empAdvAccountId,
                            'amount' => $advanceAmount,
                            'type' => 'CREDIT',
                            'description' => "Advance amount of Payroll ID : {$payroll->id} for Employee : {$payrollItem->employee->name}",
                            'reference' => $payroll->code,
                        ]);
                    }
                }
            });

            $incomeTaxAmount = (float) $payroll->payrollItems->sum('tax');

            // Payroll -> Deductions Transaction
            if ($incomeTaxAmount > 0) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $incomeTaxAccount->id,
                    'amount' => $incomeTaxAmount,
                    'type' => 'CREDIT',
                    'description' => 'Income Tax of Payroll ID : '.$payroll->id,
                    'reference' => $payroll->code,
                ]);
            }

            $remainingDeductions = $totalDeductions - $incomeTaxAmount - (float) $payroll->payrollItems->sum('imprest') - (float) $payroll->payrollItems->sum('advance');

            // Payroll -> Deductions Transaction
            if ($remainingDeductions > 0) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $deductionsAccount->id,
                    'amount' => (float) $remainingDeductions,
                    'type' => 'CREDIT',
                    'description' => 'Remaining deductions of Payroll ID : '.$payroll->id,
                    'reference' => $payroll->code,
                ]);
            }

            // Payroll -> NetPay Transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $netPayableAccount->id,
                'amount' => (float) $payroll->payrollItems->sum('net_pay'),
                'type' => 'CREDIT',
                'description' => 'Net Payable of Payroll ID : '.$payroll->id,
                'reference' => $payroll->code,
            ]);

            $payroll->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);
            DB::commit();

            return [
                'success' => true,
                'message' => 'Payroll posted successfully.',
                'data' => null,
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'error' => $e->getMessage(),
            ];
        }
    }

    public function unpost($id)
    {
        $payroll = $this->model->findOrFail($id);

        if (! $payroll) {
            return [
                'success' => false,
                'message' => 'Payroll not found',
            ];
        }

        if ($payroll->status !== 'POSTED') {
            return [
                'success' => false,
                'message' => 'Payroll is not posted',
            ];
        }
        try {
            DB::beginTransaction();
            // Find related transaction
            $transaction = Transaction::where(function ($query) use ($payroll) {
                $query->where('transactionable_id', $payroll->id)
                    ->where('transactionable_type', Payroll::class);
            })->first();

            if ($transaction) {
                TransactionDetail::where('transaction_id', $transaction->id)->delete();
                $transaction->delete();
            }

            // Update status of Payroll to PENDING
            $payroll->update([
                'status' => 'PENDING',
                'updated_by_id' => Auth::id(),
            ]);
            DB::commit();

            return [
                'success' => true,
                'data' => null,
                'message' => 'Payroll successfully unposted and transactions removed',
            ];

        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => 'Failed to unpost the Payroll',
                'error' => $e->getMessage(),
            ];
        }
    }

    public function reject($id, $reason)
    {
        $payroll = $this->model->findOrFail($id);

        if (! $payroll) {
            return [
                'success' => false,
                'message' => 'Payroll not found',
            ];
        }

        if ($payroll->status !== 'PENDING') {
            return [
                'success' => false,
                'message' => 'Invalid Payroll status for reject action',
            ];
        }

        try {
            return DB::transaction(function () use ($payroll, $reason) {

                $payroll->update([
                    'status' => 'REJECTED',
                    'updated_by_id' => Auth::id(),
                ]);

                $payroll->reason()->create([
                    'reason' => $reason,
                ]);

                return [
                    'data' => null,
                    'success' => true,
                    'message' => 'Payroll successfully rejected',
                ];
            });
        } catch (\Exception $ex) {
            return [
                'success' => false,
                'message' => 'Failed to reject the Payroll',
                'error' => $ex->getMessage(),
            ];
        }
    }
}
