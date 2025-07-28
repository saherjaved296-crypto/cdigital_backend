<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\PaymentReportsRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\PaymentReportsRequest;
use App\Http\Requests\PaymentReportSupplierWise;
use App\Http\Requests\AllPaymentReportsRequest;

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
        if($paymentReportss['success'] == true){
            return ResponseHelper::success($paymentReportss['data'],200);
        }
        return ResponseHelper::error($paymentReportss['message'],400);
    }

    public function payment_report_supplier_wise(PaymentReportSupplierWise $request)
    {
        $paymentReportSupplierWise = $this->paymentReportsRepository->payment_report_supplier_wise($request->all());
        if($paymentReportSupplierWise['success'] == true){
            return ResponseHelper::success($paymentReportSupplierWise['data'],200);
        }
        return ResponseHelper::error($paymentReportSupplierWise['message'],400);
    }

    // Payment Reports

    public function paymentJournals($modelType,AllPaymentReportsRequest $request)
    {
        $paymentReports = $this->paymentReportsRepository->paymentJournals($modelType,$request->all());
        if($paymentReports['success'] == true){
            return ResponseHelper::success($paymentReports['data'],200);
        }
        return ResponseHelper::error($paymentReports['message'],400);
    }


 
   
}
