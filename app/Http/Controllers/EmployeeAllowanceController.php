<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\EmployeeAllowanceRepositoryInterface;
use Illuminate\Http\Request;

class EmployeeAllowanceController extends Controller
{
    protected $employeeAllowanceRepository;

    public function __construct(EmployeeAllowanceRepositoryInterface $employeeAllowanceRepository)
    {
        $this->employeeAllowanceRepository = $employeeAllowanceRepository;
    }

    public function index()
    {
        $employeeAllowances = $this->employeeAllowanceRepository->all();
        return ResponseHelper::success($employeeAllowances);
    }

    public function show($id)
    {
        $response = $this->employeeAllowanceRepository->find($id);
        if($response['success'] == false) {
            return ResponseHelper::error($response['message'], 400);
        } 
        return ResponseHelper::success($response['data'],201);
    }

    public function store(Request $request)
    {
        $response = $this->employeeAllowanceRepository->create($request->all());
        if($response['success'] == false) {
            return ResponseHelper::error($response['message'], 400);
        } 
        return ResponseHelper::success($response['data'],201);
    }

    public function update(Request $request, $id)
    {
        $response = $this->employeeAllowanceRepository->update($id, $request->all());
        if($response['success'] == false) {
            return ResponseHelper::error($response['message'], 400);
        } 
        return ResponseHelper::success($response['data'],201);
    }

    public function destroy($id)
    {
        $this->employeeAllowanceRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
