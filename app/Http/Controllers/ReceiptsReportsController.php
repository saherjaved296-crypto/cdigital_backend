<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\ReceiptsReportsRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\ReceiptsReportsRequest;

class ReceiptsReportsController extends Controller
{
    protected $receiptsReportsRepository;

    public function __construct(ReceiptsReportsRepositoryInterface $receiptsReportsRepository)
    {
        $this->receiptsReportsRepository = $receiptsReportsRepository;
    }
    public function receiptsJournals($modelType,ReceiptsReportsRequest $request)
    {
        $receiptsReports = $this->receiptsReportsRepository->receiptsJournals($modelType,$request->all());
        if($receiptsReports['success'] == true){
            return ResponseHelper::success($receiptsReports['data'],200);
        }
        return ResponseHelper::error($receiptsReports['message'],400);
    }

   

   
}
