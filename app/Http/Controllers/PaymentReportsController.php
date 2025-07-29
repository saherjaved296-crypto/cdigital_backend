<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\PaymentReportsRepositoryInterface;
use Illuminate\Http\Request;

class PaymentReportsController extends Controller
{
    protected $paymentReportsRepository;

    public function __construct(PaymentReportsRepositoryInterface $paymentReportsRepository)
    {
        $this->paymentReportsRepository = $paymentReportsRepository;
    }

    public function obpBatchPrinting(Request $request)
    {
        $obpReports = $this->paymentReportsRepository->obpBatchPrinting($request->all());
        return ResponseHelper::success($obpReports);
    }

    public function index()
    {
        $paymentReportss = $this->paymentReportsRepository->all();
        return ResponseHelper::success($paymentReportss);
    }

    public function show($id)
    {
        $paymentReports = $this->paymentReportsRepository->find($id);
        return ResponseHelper::success($paymentReports);
    }

    public function store(Request $request)
    {
        $paymentReports = $this->paymentReportsRepository->create($request->all());
        return ResponseHelper::success($paymentReports,201);
    }

    public function update(Request $request, $id)
    {
        $paymentReports = $this->paymentReportsRepository->update($id, $request->all());
        return ResponseHelper::success($paymentReports);
    }

    public function destroy($id)
    {
        $this->paymentReportsRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
