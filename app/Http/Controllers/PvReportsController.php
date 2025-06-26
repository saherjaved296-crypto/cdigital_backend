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
    public function accountPayableOverCreditLimit(Request $request)
    {
        $pvReports = $this->pvReportsRepository->accountPayableOverCreditLimit($request->all());
        return ResponseHelper::success($pvReports);
    }
    public function accountPayableOverDueInvoices(Request $request)
    {
        $pvReports = $this->pvReportsRepository->accountPayableOverDueInvoices($request->all());
        return ResponseHelper::success($pvReports);
    }

   
}
