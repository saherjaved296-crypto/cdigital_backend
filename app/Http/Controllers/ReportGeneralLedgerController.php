<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\ReportGeneralLedgerRepositoryInterface;
use Illuminate\Http\Request;

class ReportGeneralLedgerController extends Controller
{
    protected $reportGeneralLedgerRepository;

    public function __construct(ReportGeneralLedgerRepositoryInterface $reportGeneralLedgerRepository)
    {
        $this->reportGeneralLedgerRepository = $reportGeneralLedgerRepository;
    }

    public function index(Request $request)
    {
        // dd($request->all());
        $reportGeneralLedgers = $this->reportGeneralLedgerRepository->all($request->all());
        return ResponseHelper::success($reportGeneralLedgers);
    }

    public function show($id)
    {
        $reportGeneralLedger = $this->reportGeneralLedgerRepository->find($id);
        return ResponseHelper::success($reportGeneralLedger);
    }

    public function store(Request $request)
    {
        $reportGeneralLedger = $this->reportGeneralLedgerRepository->create($request->all());
        return ResponseHelper::success($reportGeneralLedger,201);
    }

    public function update(Request $request, $id)
    {
        $reportGeneralLedger = $this->reportGeneralLedgerRepository->update($id, $request->all());
        return ResponseHelper::success($reportGeneralLedger);
    }

    public function destroy($id)
    {
        $this->reportGeneralLedgerRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
