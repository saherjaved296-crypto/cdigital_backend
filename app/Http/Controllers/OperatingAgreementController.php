<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\OperatingAgreementRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OperatingAgreementController extends Controller
{
    protected $operatingAgreementRepositoryRepository;

    public function __construct(OperatingAgreementRepositoryInterface $operatingAgreementRepositoryRepository)
    {
        $this->operatingAgreementRepositoryRepository = $operatingAgreementRepositoryRepository;
    }

    public function index()
    {
        $result = $this->operatingAgreementRepositoryRepository->all();

        return ResponseHelper::success($result);
    }

    public function show($id)
    {
        $result = $this->operatingAgreementRepositoryRepository->find($id);

        return ResponseHelper::success($result);
    }

    public function store(Request $request)
    {
        Log::info($request->all());
        $result = $this->operatingAgreementRepositoryRepository->create($request->all());

        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error($result['message'], 501);
    }

    public function update(Request $request, $id)
    {
        $result = $this->operatingAgreementRepositoryRepository->update($id, $request->all());

        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error($result['message'], 501);
    }

    public function destroy($id)
    {
        $this->operatingAgreementRepositoryRepository->delete($id);

        return ResponseHelper::success(null);
    }

    public function getDropdowndata()
    {
        $result = $this->operatingAgreementRepositoryRepository->getDropdownData();

        return ResponseHelper::success($result);
    }

    public function prepareAgreementSchedule(Request $request)
    {
        $result = $this->operatingAgreementRepositoryRepository->prepareAgreementSchedule($request->all());
        // Log::info($result);
        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error($result['message'], 501);
    }

    public function postAgreement($id)
    {
        $result = $this->operatingAgreementRepositoryRepository->postAgreement($id);
        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error($result['message'], 501);
    }

    public function unpostAgreement($id)
    {
        $result = $this->operatingAgreementRepositoryRepository->unpostAgreement($id);
        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error($result['message'], 501);
    }
}
