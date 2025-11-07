<?php

namespace App\Http\Controllers\Dashboards;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PurchaseRequisition;
use App\Models\PurchaseOrder;
use App\Models\TaxPayment;
use App\Models\VendorBankPayment;
use App\Models\TotalSaleTax;
use App\Models\VbpvTax;


class CompanyAdminDashboardController extends Controller
{

    public function widgetsData(){
        $pendingPRs = PurchaseRequisition::whereStatus('PENDING')->count();
        $pendingPOs = PurchaseOrder::whereStatus('PENDING')->count();
        $pendingTaxPaymments = $this->getPendingVendorTaxPaymmments();
        // $pendingVendorBankPaymentCount = VendorBankPayment::whereStatus('PENDING')->count();
        $pendingVendorBankPaymentAmount = VendorBankPayment::whereStatus('PENDING')->sum('total_amount');

        return response()->json([
            'pendingPRs'=>$pendingPRs,
            'pendingPOs'=>$pendingPOs,
            'pendingTaxPayments'=>$pendingTaxPaymments,
            // 'pendingVendorBankPaymentCount'=>$pendingVendorBankPaymentCount,
            'pendingVendorBankPaymentAmount'=>$pendingVendorBankPaymentAmount,

        ]);
    }
    private function getPendingVendorTaxPaymmments(){
        return TotalSaleTax::whereIsPaid(0)->sum('amount') + VbpvTax::whereIsPaid(0)->sum('amount');
    }
}
