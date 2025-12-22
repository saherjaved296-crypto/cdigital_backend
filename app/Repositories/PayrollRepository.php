<?php

namespace App\Repositories;

use App\Models\Allowance;
use App\Models\ChartOfAccount;
use App\Models\Employee;
use App\Models\JournalVoucher;
use App\Models\Payroll;
use App\Models\PayrollItem;
use App\Models\Projects;
use App\Models\Transaction;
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
                'journalVoucher:id,code',
            ])->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        // Get List of Allowances
        $allowances = Allowance::whereType('ALLOWANCE')->whereHas('employeeAllowances')->select('id', 'name', 'code', 'is_editable')->get();
        $deductions = Allowance::whereType('DEDUCTION')->whereHas('employeeAllowances')->select('id', 'name', 'code', 'is_editable')->get();

        $payroll = $this->model->with([
            'company',
            'department',
            'journalVoucher:id,code',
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
                'journalVoucher' => $payroll->journalVoucher,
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
        $allowances = Allowance::whereType('ALLOWANCE')->whereHas('employeeAllowances')->select('id', 'name', 'code', 'is_editable')->get();
        $deductions = Allowance::whereType('DEDUCTION')->whereHas('employeeAllowances')->select('id', 'name', 'code', 'is_editable')->get();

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
                throw new Exception('No A/c found with category name [Staff Salary].', 422);
            }

            $overtimeAccount = ChartOfAccount::whereHas('accountCategory', function ($q) {
                $q->whereName('Overtime');
            })->first();

            if (! $overtimeAccount) {
                throw new Exception('No A/c found with category name [Overtime].', 422);
            }

            $incomeTaxAccount = ChartOfAccount::whereHas('accountCategory', function ($q) {
                $q->whereName('Income Tax');
            })->first();

            if (! $incomeTaxAccount) {
                throw new Exception('No A/c found with category name [Income Tax].', 422);
            }

            // Accumulated deductions of Payroll
            $deductionsAccount = ChartOfAccount::whereHas('accountCategory', function ($q) {
                $q->whereName('Deductions');
            })->first();

            if (! $deductionsAccount) {
                throw new Exception('No A/c found with category name [Deductions].', 422);
            }
            // Accumulated Net Pay of Payroll
            $netPayableAccount = ChartOfAccount::whereHas('accountCategory', function ($q) {
                $q->whereName('Net Payable');
            })->first();

            if (! $netPayableAccount) {
                throw new Exception('No A/c found with category name [Net Payable].', 422);
            }

            $payroll->load(['department:id,name', 'payrollItems.employee.employeeDetail']);

            // JV Items to be debited
            $totalGrossSalary = (float) $payroll->payrollItems->sum('gross_salary') - (float) $payroll->payrollItems->sum('leave_without_pay_amount');
            $totalOvertime = (float) $payroll->payrollItems->sum('overtime');

            // JV Items to be credited
            $totalDeductions = (float) $payroll->payrollItems->sum('deductions') - (float) $payroll->payrollItems->sum('leave_without_pay_amount');
            $totalNetPay = (float) $payroll->payrollItems->sum('net_pay');

            // Rounding float values to two decimal, otherwise comparision may
            // sometime fail due to long percision of float values
            $debits = round($totalGrossSalary + $totalOvertime, 2);
            $credits = round($totalDeductions + $totalNetPay, 2);

            if ($debits !== $credits) {
                throw new Exception('Debit and Credit amounts must be equal.', 422);
            }

            $jvRepository = new JournalVoucherRepository(new JournalVoucher);
            // JV Data
            $jvData = [
                'type' => 'JOURNAL_VOUCHER',
                'date' => getLastDateOfPeriod($payroll->period),
                'refrence_number' => "Payroll ID : {$payroll->id}",
                'description' => "Payroll JV for Period : {$payroll->period} Department Name : {$payroll->department->name}",
                'project_id' => Projects::firstOrFail()->id,
                'accounts' => [],   // JV Items will be added separately
            ];

            // JV Item : Gross Salary
            $jvData['accounts'][] = [
                'account_id' => $grossSalaryAccount->id,
                'debit_amount' => round($totalGrossSalary, 2),
            ];

            // JV Item : Overtime
            if ($totalOvertime > 0) {
                $jvData['accounts'][] = [
                    'account_id' => $overtimeAccount->id,
                    'debit_amount' => round($totalOvertime, 2),
                ];
            }

            // JV items : Imprest and Advance of each employee
            $payroll->payrollItems->each(function ($payrollItem) use (&$jvData) {
                $imprestAmount = (float) $payrollItem->imprest;
                if ($imprestAmount > 0) {
                    $empImprestAccountId = $payrollItem->employee->employeeDetail?->impresed_account;

                    if (empty($empImprestAccountId)) {
                        throw new Exception("No A/c found to credit the Imprest amount : {$imprestAmount} for Employee : {$payrollItem->employee->name}", 422);
                    } else {
                        $jvData['accounts'][] = [
                            'account_id' => $empImprestAccountId,
                            'credit_amount' => round($imprestAmount, 2),
                        ];
                    }
                }
                $advanceAmount = (float) $payrollItem->advance;
                if ($advanceAmount > 0) {
                    $empAdvAccountId = $payrollItem->employee->employeeDetail?->adv_account;

                    if (empty($empAdvAccountId)) {
                        throw new Exception("No A/c found to credit the Advance amount : {$advanceAmount} for Employee : {$payrollItem->employee->name}", 422);
                    } else {
                        $jvData['accounts'][] = [
                            'account_id' => $empAdvAccountId,
                            'credit_amount' => round($advanceAmount, 2),
                        ];
                    }
                }
            });

            // JV Item -> Income Tax Deductions
            $incomeTaxAmount = $payroll->payrollItems->sum('tax');
            if ($incomeTaxAmount > 0) {
                $jvData['accounts'][] = [
                    'account_id' => $incomeTaxAccount->id,
                    'credit_amount' => round($incomeTaxAmount, 2),
                ];
            }

            $listOfDeductions = Allowance::whereType('DEDUCTION')->whereHas('employeeAllowances')->select('id', 'name', 'code')->get();
            $payrollDeductions = [];

            foreach ($listOfDeductions as $deduction) {
                $deductionId = $deduction->id;
                $total = $payroll->payrollItems->sum(function ($item) use ($deductionId) {
                    $deductions = $item->deductions_json ?? [];

                    // Ensuring it's actually an array
                    if (! is_array($deductions)) {
                        return 0;
                    }

                    $deduction = collect($deductions)
                        ->firstWhere('allowance_id', $deductionId);
                    if ($deduction) {
                        if ($deduction['allowance_detail']['amount_based_on'] === 'GROSS_SALARY' && $deduction['allowance_detail']['amount_type'] === 'PERCENTAGE') {
                            $grosSalary = $item['gross_salary'];
                            Log::info($grosSalary);
                            $amount = (float) ($item['gross_salary'] * (float) ($deduction['allowance_detail']['percentage'] / 100));
                            $amount = round($amount, 2);
                            Log::info($deduction['allowance_detail']['name'].' : '.$amount);

                            return $amount;
                        } else {
                            return $deduction['allowance_amount'];
                        }
                    } else {
                        return 0;
                    }
                });
                $payrollDeductions[] = [
                    'id' => $deductionId,
                    'code' => $deduction->code,
                    'sum' => $total,
                ];
            }
            // Deductions of IMPREST and ADVANCE will be credited to accounts confingured for each Empolyee
            // Deduction pertaining to Income Tax will be credited to account category "Income Tax"
            // Each deduction other then (IMPREST, ADVANCE and INCOME TAX) will go to their respective
            // account. For this accounts must exist with category "[dudection_code] Deduction"
            collect($payrollDeductions)->each(function ($deduction, $key) use (&$jvData) {
                if ($deduction['sum'] > 0) {

                    $accountCategoryName = $deduction['code'].' Deductions';

                    $accountId = ChartOfAccount::whereHas('accountCategory', function ($q) use ($deduction) {
                        $q->whereName($deduction['code'].' Deductions');
                    })->first()?->id;

                    if (! $accountId) {
                        throw new Exception("No A/c found with category name [{$accountCategoryName}].", 422);
                    }

                    $jvData['accounts'][] = [
                        'account_id' => $accountId,
                        'credit_amount' => round($deduction['sum'], 2),
                    ];
                }
            });

            $otherDeductions = round($payroll->payrollItems->sum('other'), 2);

            // JV Item -> other Deductions
            if ($otherDeductions > 0) {
                $jvData['accounts'][] = [
                    'account_id' => $deductionsAccount->id,
                    'credit_amount' => round($otherDeductions, 2),
                ];
            }

            // JV Item: NetPay Transaction
            $jvData['accounts'][] = [
                'account_id' => $netPayableAccount->id,
                'credit_amount' => round($payroll->payrollItems->sum('net_pay'), 2),
            ];

            Log::info($jvData);

            // save JV in DB
            // $result = $jvRepository->create('type', $jvData);

            // // Post JV
            // $result = $jvRepository->postjournalVoucher('type', $result['journalVoucher']->id, $jvData);

            // if ($result['success'] === false) {
            //     throw new Exception('JV Error : '.$result['message']);
            // }
            // // Update Payroll status
            // $payroll->update([
            //     'status' => 'POSTED',
            //     'approved_by_id' => Auth::id(),
            //     'posted_by_id' => Auth::id(),
            //     'approved_date' => now(),
            //     'journal_voucher_id' => $result['journalVoucher']->id,
            // ]);
            // DB::commit();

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
            // $payroll->load('journalVoucher');

            $payroll->journalVoucher?->forceDelete();
            // Update status of Payroll to PENDING
            $payroll->update([
                'journal_voucher_id' => null,
                'posted_by_id' => null,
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

    public function payslips(array $data)
    {
        $payrolls = Payroll::where(function ($query) use ($data) {
            $query->wherePeriod($data['period'])
                ->whereDepartmentId($data['department_id']);
        })->with('payrollItems', function ($subQuery) use ($data) {
            $subQuery->whereIn('employee_id', $data['employee_ids'])
                ->with(['employee.employeeDetail.jobTitle']);
        })->with(['company'])->first();

        return [
            'data' => $payrolls,
            'success' => true,
            'message' => 'Payslip data received',
        ];
    }
}
