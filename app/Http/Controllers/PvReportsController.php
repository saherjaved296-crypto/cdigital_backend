<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\PvReportsRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\PurchaseVoucherJournalRequest;

class PvReportsController extends Controller
{
    protected $pvReportsRepository;

    public function __construct(PvReportsRepositoryInterface $pvReportsRepository)
    {
        $this->pvReportsRepository = $pvReportsRepository;
    }

    public function pvBatchPrinting(Request $request)
    {
        $pvReports = $this->pvReportsRepository->pvBatchPrinting($request->all());
        return ResponseHelper::success($pvReports);
    }
    
    public function purchaseVoucherJournal(PurchaseVoucherJournalRequest $request){
        $purchaseVoucherJOurnal = $this->pvReportsRepository->purchase_voucher_journal($request->all());
        if($purchaseVoucherJOurnal['success'] == true){
            return ResponseHelper::success($purchaseVoucherJOurnal['data'],200);
        }
        return ResponseHelper::error($purchaseVoucherJOurnal['message'],400);
    }

    public function accountPayableAgingSummery(Request $request)
    {
        $pvReports = $this->pvReportsRepository->accountPayableAgingSummery($request->all());
        return ResponseHelper::success($pvReports);
    }
    public function accountPayableAgingDetail(Request $request)
    {
        $pvReports = $this->pvReportsRepository->accountPayableAgingDetail($request->all());
        return ResponseHelper::success($pvReports);
    }
    public function accountPayableOverCreditLimit(Request $request)
    {
        $pvReports = $this->pvReportsRepository->accountPayableOverCreditLimit($request->all());
        return ResponseHelper::success($pvReports);
    }
    public function accountPayableOverDueInvoices(Request $request)
    {
        $pvReports = $this->pvReportsRepository->accountPayableOverDueInvoices($request->all());
        return ResponseHelper::success($pvReports);
    }

   
}
