<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\EmployeeRepositoryInterface;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    protected $employeeRepository;

    public function __construct(EmployeeRepositoryInterface $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
    }

    public function index()
    {
        $employees = $this->employeeRepository->all();
        return ResponseHelper::success($employees);
    }

    public function show($id)
    {
        $employee = $this->employeeRepository->find($id);
        return ResponseHelper::success($employee);
    }

    public function store(Request $request)
    {
        $employee = $this->employeeRepository->create($request->all());
        return ResponseHelper::success($employee,201);
    }

    public function update(Request $request, $id)
    {
        $employee = $this->employeeRepository->update($id, $request->all());
        return ResponseHelper::success($employee);
    }

    public function destroy($id)
    {
        $this->employeeRepository->delete($id);
        return ResponseHelper::success(null);
    }
    public function getEmployees()
    {
        $response = $this->employeeRepository->getEmployees();
        return ResponseHelper::success($response);
    }
}
