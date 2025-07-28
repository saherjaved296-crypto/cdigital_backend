<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\ReportGeneralLedgerRepositoryInterface;
use Illuminate\Http\Request;

class ReportGeneralLedgerController extends Controller
{
    protected $reportGeneralLedgerRepository;

    public function __construct(ReportGeneralLedgerRepositoryInterface $reportGeneralLedgerRepository)
    {
        $this->reportGeneralLedgerRepository = $reportGeneralLedgerRepository;
    }

    public function index(Request $request)
    {
        // dd($request->all());
        $reportGeneralLedgers = $this->reportGeneralLedgerRepository->all($request->all());
        return ResponseHelper::success($reportGeneralLedgers);
    }

    public function subSidiaryLedger(Request $request)
    {
        $reportGeneralLedgers = $this->reportGeneralLedgerRepository->subSidiaryLedger($request->all());
        return ResponseHelper::success($reportGeneralLedgers);
    }
}
