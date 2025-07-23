<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\AllowanceRepositoryInterface;
use Illuminate\Http\Request;

class AllowanceController extends Controller
{
    protected $allowanceRepository;

    public function __construct(AllowanceRepositoryInterface $allowanceRepository)
    {
        $this->allowanceRepository = $allowanceRepository;
    }

    public function index()
    {
        $allowances = $this->allowanceRepository->all();
        return ResponseHelper::success($allowances);
    }

    public function show($id)
    {
        $response = $this->allowanceRepository->find($id);
        if($response['success'] == false) {
            return ResponseHelper::error($response['message'], 400);
        } 
        return ResponseHelper::success($response['data'],201);
    }

    public function store(Request $request)
    {
        $response = $this->allowanceRepository->create($request->all());
        if($response['success'] == false) {
            return ResponseHelper::error($response['message'], 400);
        } 
        return ResponseHelper::success($response['data'],201);
    }

    public function update(Request $request, $id)
    {
        $response = $this->allowanceRepository->update($id, $request->all());
        if($response['success'] == false) {
            return ResponseHelper::error($response['message'], 400);
        } 
        return ResponseHelper::success($response['data'],201);
    }

    public function destroy($id)
    {
        $this->allowanceRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getAllowances()
    {
        $response = $this->allowanceRepository->getAllowances();
        if($response['success'] == false) {
            return ResponseHelper::error($response['message'], 400);
        } 
        return ResponseHelper::success($response['data'],200);
    }s
}
