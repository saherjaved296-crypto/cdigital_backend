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

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $employees = $this->employeeRepository->all($itemsPerPage, $search);

        return response()->json([
            'success' => true,
            'data' => $employees, 
        ]);
    }

    public function show($id)
    {
        $employee = $this->employeeRepository->find($id);
        return ResponseHelper::success($employee);
    }

    public function store(Request $request)
    {
        $employee = $this->employeeRepository->create($request->all());
        if($employee['success'] == true){
            return ResponseHelper::success($employee['data'],200);
        }
        return ResponseHelper::error($employee['message'],400);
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
