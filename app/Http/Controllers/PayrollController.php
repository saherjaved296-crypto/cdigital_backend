<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\PayrollRepositoryInterface;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    protected $payrollRepository;

    public function __construct(PayrollRepositoryInterface $payrollRepository)
    {
        $this->payrollRepository = $payrollRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $payrolls = $this->payrollRepository->all($itemsPerPage, $search);

        return ResponseHelper::success($payrolls);
    }

    public function show($id)
    {
        $payroll = $this->payrollRepository->find($id);

        return ResponseHelper::success($payroll);
    }

    public function store(Request $request)
    {
        $payroll = $this->payrollRepository->create($request->all());

        return ResponseHelper::success($payroll, 201);
    }

    public function update(Request $request, $id)
    {
        $payroll = $this->payrollRepository->update($id, $request->all());

        return ResponseHelper::success($payroll);
    }

    public function destroy($id)
    {
        $this->payrollRepository->delete($id);

        return ResponseHelper::success(null);
    }

    public function calculatePayroll()
    {
        $payroll = $this->payrollRepository->calculatePayroll();
        if ($payroll['success'] == true) {
            return ResponseHelper::success($payroll['data'], 200);
        }

        return ResponseHelper::error($payroll['message'], 400);
    }

    public function postPayroll($id)
    {
        $result = $this->payrollRepository->post($id);

        if ($result['success'] == true) {
            return ResponseHelper::success($result['data'], 200);
        }

        return ResponseHelper::error($result['message'], 400);
    }

    public function unPostPayroll($id)
    {
        $result = $this->payrollRepository->unpost($id);

        if ($result['success'] == true) {
            return ResponseHelper::success($result['data'], 200);
        }

        return ResponseHelper::error($result['message'], 400);
    }

    public function rejectPayroll(Request $request, $id)
    {
        $result = $this->payrollRepository->reject($id, $request->get('description'));

        if ($result['success'] == true) {
            return ResponseHelper::success($result['data'], 200);
        }

        return ResponseHelper::error($result['message'], 400);
    }

    public function getPayslips(Request $request)
    {
        $request->validate([
            'period' => ['required'],
            'department_id' => ['required'],
            'employee_ids' => ['required', 'array', 'min:1'],
        ]);

        $result = $this->payrollRepository->payslips($request->all());

        if ($result['success'] == true) {
            return ResponseHelper::success($result['data'], 200);
        }

        return ResponseHelper::error($result['message'], 400);
    }
}
