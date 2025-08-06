<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\CbrReportsRepositoryInterface;
use Illuminate\Http\Request;

class CbrReportsController extends Controller
{
    protected $cbrReportsRepository;

    public function __construct(CbrReportsRepositoryInterface $cbrReportsRepository)
    {
        $this->cbrReportsRepository = $cbrReportsRepository;
    }

    public function cbrBatchPrinting(Request $request)
    {
        $cbrReports = $this->cbrReportsRepository->cbrBatchPrinting($request->all());
        return ResponseHelper::success($cbrReports);
    }

    public function obrBatchPrinting(Request $request)
    {
        $obrReports = $this->cbrReportsRepository->obrBatchPrinting($request->all());
        return ResponseHelper::success($obrReports);
    }


    public function index()
    {
        $cbrReportss = $this->cbrReportsRepository->all();
        return ResponseHelper::success($cbrReportss);
    }

    public function show($id)
    {
        $cbrReports = $this->cbrReportsRepository->find($id);
        return ResponseHelper::success($cbrReports);
    }

    public function store(Request $request)
    {
        $cbrReports = $this->cbrReportsRepository->create($request->all());
        return ResponseHelper::success($cbrReports,201);
    }

    public function update(Request $request, $id)
    {
        $cbrReports = $this->cbrReportsRepository->update($id, $request->all());
        return ResponseHelper::success($cbrReports);
    }

    public function destroy($id)
    {
        $this->cbrReportsRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
