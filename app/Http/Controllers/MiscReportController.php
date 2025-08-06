<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\MiscReportRepositoryInterface;
use Illuminate\Http\Request;

class MiscReportController extends Controller
{
    protected $miscReportRepository;

    public function __construct(MiscReportRepositoryInterface $miscReportRepository)
    {
        $this->miscReportRepository = $miscReportRepository;
    }

    public function index()
    {
        $miscReports = $this->miscReportRepository->all();
        return ResponseHelper::success($miscReports);
    }

    public function projectExpense(Request $request)
    {
        $projectExpense = $this->miscReportRepository->projectExpense($request->all());
        return ResponseHelper::success($projectExpense);
    }

    public function show($id)
    {
        $miscReport = $this->miscReportRepository->find($id);
        return ResponseHelper::success($miscReport);
    }

    public function store(Request $request)
    {
        $miscReport = $this->miscReportRepository->create($request->all());
        return ResponseHelper::success($miscReport,201);
    }

    public function update(Request $request, $id)
    {
        $miscReport = $this->miscReportRepository->update($id, $request->all());
        return ResponseHelper::success($miscReport);
    }

    public function destroy($id)
    {
        $this->miscReportRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
