<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\EmployeeEducationRepositoryInterface;
use Illuminate\Http\Request;

class EmployeeEducationController extends Controller
{
    protected $employeeEducationRepository;

    public function __construct(EmployeeEducationRepositoryInterface $employeeEducationRepository)
    {
        $this->employeeEducationRepository = $employeeEducationRepository;
    }

    public function index(Request $request, $employee_id)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $employeeEducation = $this->employeeEducationRepository->all($itemsPerPage, $search, $employee_id);

        return response()->json([
            'success' => true,
            'data' => $employeeEducation, 
        ]);
    }

    public function show($id)
    {
        $employeeEducation = $this->employeeEducationRepository->find($id);
        return ResponseHelper::success($employeeEducation);
    }

    public function store(Request $request)
    {
        $employeeEducation = $this->employeeEducationRepository->create($request->all());
        if($employeeEducation['success'] == true){
            return ResponseHelper::success($employeeEducation['data'],200);
        }
        return ResponseHelper::error($employeeEducation['message'],400);
    }

    public function update(Request $request, $id)
    {
        $employeeEducation = $this->employeeEducationRepository->update($id, $request->all());
        if($employeeEducation['success'] == true){
            return ResponseHelper::success($employeeEducation,201);
        }

        return ResponseHelper::error($employeeEducation['message'],400);
    }

    public function destroy($id)
    {
        $this->employeeEducationRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
