<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\EmployeeDetailRepositoryInterface;
use Illuminate\Http\Request;

class EmployeeDetailController extends Controller
{
    protected $employeeDetailRepository;

    public function __construct(EmployeeDetailRepositoryInterface $employeeDetailRepository)
    {
        $this->employeeDetailRepository = $employeeDetailRepository;
    }

    public function index(Request $request, $employee_id)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $employeeDetail = $this->employeeDetailRepository->all($itemsPerPage, $search, $employee_id);

        return response()->json([
            'success' => true,
            'data' => $employeeDetail, 
        ]);
    }

    public function show($employee_id)
    {
        $employeeDetail = $this->employeeDetailRepository->find($employee_id);
        return ResponseHelper::success($employeeDetail);
    }

    public function store(Request $request)
    {
        $employeeDetail = $this->employeeDetailRepository->create($request->all());
        if($employeeDetail['success'] == true){
            return ResponseHelper::success($employeeDetail['data'],200);
        }
        return ResponseHelper::error($employeeDetail['message'],400);
    }

    public function update(Request $request, $employee_id)
    {
        $employeeDetail = $this->employeeDetailRepository->update($employee_id, $request->all());
        return ResponseHelper::success($employeeDetail);
    }

    public function destroy($id)
    {
        $this->employeeDetailRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
