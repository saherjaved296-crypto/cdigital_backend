<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\SalesReportsRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\SalesReportsRequest;

class SalesReportsController extends Controller
{
    protected $salesReportsRepository;

    public function __construct(SalesReportsRepositoryInterface $salesReportsRepository)
    {
        $this->salesReportsRepository = $salesReportsRepository;
    }

    public function salesJournalsReports($modelType,SalesReportsRequest $request)
    {
        $salesReports = $this->salesReportsRepository->salesJournalsReports($modelType,$request->all());
        if($salesReports['success'] == true){
            return ResponseHelper::success($salesReports['data'],200);
        }
        return ResponseHelper::error($salesReports['message'],400);
    }
}
