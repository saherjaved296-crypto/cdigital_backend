<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\PaymentReportsRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\PaymentReportsRequest;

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

 
   
}
