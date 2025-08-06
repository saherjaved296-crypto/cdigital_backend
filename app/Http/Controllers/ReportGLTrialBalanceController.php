<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\ReportGLTrialBalanceRepositoryInterface;
use Illuminate\Http\Request;

class ReportGLTrialBalanceController extends Controller
{
    protected $reportGLTrialBalanceRepository;

    public function __construct(ReportGLTrialBalanceRepositoryInterface $reportGLTrialBalanceRepository)
    {
        $this->reportGLTrialBalanceRepository = $reportGLTrialBalanceRepository;
    }

    public function index(Request $request)
    {
        // return($request->all());
        $reportGLTrialBalances = $this->reportGLTrialBalanceRepository->all($request->all());
        return ResponseHelper::success($reportGLTrialBalances);
    }

    
}
