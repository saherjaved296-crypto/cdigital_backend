<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\PvReportsRepositoryInterface;
use Illuminate\Http\Request;

class PvReportsController extends Controller
{
    protected $pvReportsRepository;

    public function __construct(PvReportsRepositoryInterface $pvReportsRepository)
    {
        $this->pvReportsRepository = $pvReportsRepository;
    }

    public function pvBatchPrinting(Request $request)
    {
        $pvReports = $this->pvReportsRepository->pvBatchPrinting($request->all());
        return ResponseHelper::success($pvReports);
    }

    public function accountPayableAgingSummery(Request $request)
    {
        $pvReports = $this->pvReportsRepository->accountPayableAgingSummery($request->all());
        return ResponseHelper::success($pvReports);
    }
    public function accountPayableAgingDetail(Request $request)
    {
        $pvReports = $this->pvReportsRepository->accountPayableAgingDetail($request->all());
        return ResponseHelper::success($pvReports);
    }

    public function show($id)
    {
        $pvReports = $this->pvReportsRepository->find($id);
        return ResponseHelper::success($pvReports);
    }

    public function store(Request $request)
    {
        $pvReports = $this->pvReportsRepository->create($request->all());
        return ResponseHelper::success($pvReports,201);
    }

    public function update(Request $request, $id)
    {
        $pvReports = $this->pvReportsRepository->update($id, $request->all());
        return ResponseHelper::success($pvReports);
    }

    public function destroy($id)
    {
        $this->pvReportsRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
