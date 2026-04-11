<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\PayrollSettingRepositoryInterface;
use Illuminate\Http\Request;

class PayrollSettingController extends Controller
{
    protected $payrollSettingRepository;

    public function __construct(PayrollSettingRepositoryInterface $payrollSettingRepository)
    {
        $this->payrollSettingRepository = $payrollSettingRepository;
    }

    public function index()
    {
        $payrollSettings = $this->payrollSettingRepository->all();

        return ResponseHelper::success($payrollSettings);
    }

    public function show($id)
    {
        $payrollSetting = $this->payrollSettingRepository->find($id);

        return ResponseHelper::success($payrollSetting);
    }

    public function store(Request $request)
    {
        $payrollSetting = $this->payrollSettingRepository->create($request->all());

        return ResponseHelper::success($payrollSetting, 201);
    }

    public function update(Request $request, $id)
    {
        $payrollSetting = $this->payrollSettingRepository->update($id, $request->all());

        return ResponseHelper::success($payrollSetting);
    }

    public function destroy($id)
    {
        $this->payrollSettingRepository->delete($id);

        return ResponseHelper::success(null);
    }
}
