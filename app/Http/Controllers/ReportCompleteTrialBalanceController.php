<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\ReportCompleteTrialBalanceRepositoryInterface;
use Illuminate\Http\Request;

class ReportCompleteTrialBalanceController extends Controller
{
    protected $reportCompleteTrialBalanceRepository;

    public function __construct(ReportCompleteTrialBalanceRepositoryInterface $reportCompleteTrialBalanceRepository)
    {
        $this->reportCompleteTrialBalanceRepository = $reportCompleteTrialBalanceRepository;
    }

    public function index(Request $request)
    {
        $reportCompleteTrialBalances = $this->reportCompleteTrialBalanceRepository->all($request->all());
        return ResponseHelper::success($reportCompleteTrialBalances);
    }

    
}
