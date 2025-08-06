<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\ChartOfAccount;
use App\Repositories\Interfaces\ChartOfAccountReportRepositoryInterface;
use Illuminate\Http\Request;

class ChartOfAccountReportController extends Controller
{
    protected $chartOfAccountReportRepository;

    public function __construct(ChartOfAccountReportRepositoryInterface $chartOfAccountReportRepository)
    {
        $this->chartOfAccountReportRepository = $chartOfAccountReportRepository;
    }

    public function index(Request $request)
    {
        $chartOfAccountReports = $this->chartOfAccountReportRepository->all($request->all());
        return ResponseHelper::success($chartOfAccountReports);
    }
}
