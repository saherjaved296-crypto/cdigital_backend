<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\GLReportsRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\GLReportsRequest;

class GLReportsController extends Controller
{
    protected $gLReportsRepository;

    public function __construct(GLReportsRepositoryInterface $gLReportsRepository)
    {
        $this->gLReportsRepository = $gLReportsRepository;
    }

    public function GLJournals($modelType,GLReportsRequest $request)
    {
        $glReports = $this->gLReportsRepository->GLJournals($modelType,$request->all());
        if($glReports['success'] == true){
            return ResponseHelper::success($glReports['data'],200);
        }
        return ResponseHelper::error($glReports['message'],400);
    }
}
