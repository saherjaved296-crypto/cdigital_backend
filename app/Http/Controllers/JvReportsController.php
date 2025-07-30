<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\JvReportsRepositoryInterface;
use Illuminate\Http\Request;

class JvReportsController extends Controller
{
    protected $jvReportsRepository;

    public function __construct(JvReportsRepositoryInterface $jvReportsRepository)
    {
        $this->jvReportsRepository = $jvReportsRepository;
    }

    public function jvBatchPrinting(Request $request)
    {
        $jvReports = $this->jvReportsRepository->jvBatchPrinting($request->all());
        return ResponseHelper::success($jvReports);
    }


    public function index()
    {
        $jvReportss = $this->jvReportsRepository->all();
        return ResponseHelper::success($jvReportss);
    }

    public function show($id)
    {
        $jvReports = $this->jvReportsRepository->find($id);
        return ResponseHelper::success($jvReports);
    }

    public function store(Request $request)
    {
        $jvReports = $this->jvReportsRepository->create($request->all());
        return ResponseHelper::success($jvReports,201);
    }

    public function update(Request $request, $id)
    {
        $jvReports = $this->jvReportsRepository->update($id, $request->all());
        return ResponseHelper::success($jvReports);
    }

    public function destroy($id)
    {
        $this->jvReportsRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
