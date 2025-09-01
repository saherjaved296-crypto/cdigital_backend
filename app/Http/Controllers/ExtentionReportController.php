<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\ExtentionReportRepositoryInterface;
use Illuminate\Http\Request;

class ExtentionReportController extends Controller
{
    protected $extentionReportRepository;

    public function __construct(ExtentionReportRepositoryInterface $extentionReportRepository)
    {
        $this->extentionReportRepository = $extentionReportRepository;
    }

    public function index()
    {
        $extentionReportRepositorys = $this->extentionReportRepository->all(request()->all());
        return ResponseHelper::success($extentionReportRepositorys);
    }
}
