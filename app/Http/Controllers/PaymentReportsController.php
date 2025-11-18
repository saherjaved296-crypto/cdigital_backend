<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\AllPaymentReportsRequest;
use App\Http\Requests\PaymentReportsRequest;
use App\Http\Requests\PaymentReportSupplierWise;
use App\Repositories\Interfaces\PaymentReportsRepositoryInterface;
use Illuminate\Http\Request;

class PaymentReportsController extends Controller
{
    protected $paymentReportsRepository;

    public function __construct(PaymentReportsRepositoryInterface $paymentReportsRepository)
    {
        $this->paymentReportsRepository = $paymentReportsRepository;
    }

    public function payment_report_bank_wise(PaymentReportsRequest $request)
    {
        $paymentReportss = $this->paymentReportsRepository->payment_report_bank_wise($request->all());
        if ($paymentReportss['success'] == true) {
            return ResponseHelper::success($paymentReportss['data'], 200);
        }

        return ResponseHelper::error($paymentReportss['message'], 400);
    }

    public function payment_report_supplier_wise(PaymentReportSupplierWise $request)
    {
        $paymentReportSupplierWise = $this->paymentReportsRepository->payment_report_supplier_wise($request->all());
        if ($paymentReportSupplierWise['success'] == true) {
            return ResponseHelper::success($paymentReportSupplierWise['data'], 200);
        }

        return ResponseHelper::error($paymentReportSupplierWise['message'], 400);
    }

    // Payment Reports

    public function paymentJournals($modelType, AllPaymentReportsRequest $request)
    {
        $paymentReports = $this->paymentReportsRepository->paymentJournals($modelType, $request->all());
        if ($paymentReports['success'] == true) {
            return ResponseHelper::success($paymentReports['data'], 200);
        }

        return ResponseHelper::error($paymentReports['message'], 400);
    }

    public function obpBatchPrinting(Request $request)
    {
        $obpReports = $this->paymentReportsRepository->obpBatchPrinting($request->all());

        return ResponseHelper::success($obpReports);
    }

    public function vbpBatchPrinting(Request $request)
    {
        $vbpReports = $this->paymentReportsRepository->vbpBatchPrinting($request->all());

        return ResponseHelper::success($vbpReports);
    }

    public function vdnBatchPrinting(Request $request)
    {
        $vdnReports = $this->paymentReportsRepository->vdnBatchPrinting($request->all());

        return ResponseHelper::success($vdnReports);
    }

    public function crvBatchPrinting(Request $request)
    {
        $crvReports = $this->paymentReportsRepository->crvBatchPrinting($request->all());

        return ResponseHelper::success($crvReports);
    }

    public function tpvBatchPrinting(Request $request)
    {
        $tpvReports = $this->paymentReportsRepository->tpvBatchPrinting($request->all());

        return ResponseHelper::success($tpvReports);
    }

    public function btvBatchPrinting(Request $request)
    {
        $btvReports = $this->paymentReportsRepository->btvBatchPrinting($request->all());

        return ResponseHelper::success($btvReports);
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

        return ResponseHelper::success($paymentReports, 201);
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
