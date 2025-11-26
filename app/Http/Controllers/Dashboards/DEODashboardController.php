<?php

namespace App\Http\Controllers\Dashboards;

use App\Http\Controllers\Controller;
use App\Models\BankTransferVoucher;
use App\Models\CustomerBankReceipt;
use App\Models\CustomerCreditNote;
use App\Models\CustomerRefundVoucher;
use App\Models\OtherBankPayment;
use App\Models\PurchaseRequisition;
use App\Models\PurchaseVoucher;
use App\Models\Sale;
use App\Models\TaxPayment;
use App\Models\VendorBankPayment;
use Illuminate\Support\Facades\Auth;

class DEODashboardController extends Controller
{
    public function getPendingVouchersCount()
    {
        $requisitions = PurchaseRequisition::doesntHave('purchaseVoucher')->count();
        $purchaseVouchers = PurchaseVoucher::whereStatus('PENDING')->count();
        $vendorBankPayments = VendorBankPayment::whereStatus('PENDING')->count();
        $customerBankReceipts = CustomerBankReceipt::whereStatus('PENDING')->count();
        $otherBankVouchers = OtherBankPayment::whereStatus('PENDING')->count();
        $customerReceipts = Sale::whereStatus('POSTED')->doesntHave('saleCustomerBankReceipts')->count();

        return [
            'requisitions' => $requisitions,
            'purchaseVouchers' => $purchaseVouchers,
            'vendorBankPayments' => $vendorBankPayments,
            'customerBankReceipts' => $customerBankReceipts,
            'otherBankVouchers' => $otherBankVouchers,
            'customerReceipts' => $customerReceipts,
            'total' => $requisitions + $purchaseVouchers + $vendorBankPayments + $customerBankReceipts + $otherBankVouchers + $customerReceipts,
        ];

    }

    public function getRecentEnteries()
    {
        $userId = Auth::id();
        // $requisition = PurchaseRequisition::whereCreatedById($userId)->latest()->first();
        $purchaseVoucher = PurchaseVoucher::whereCreatedById($userId)->latest()->first();
        $vendorBankPayment = VendorBankPayment::whereCreatedById($userId)->latest()->first();
        $customerBankReceipt = CustomerBankReceipt::whereCreatedById($userId)->latest()->first();
        $otherBankVoucher = OtherBankPayment::whereCreatedById($userId)->latest()->first();
        $customerReceipt = Sale::whereCreatedById($userId)->latest()->first();
        $taxPayment = TaxPayment::whereCreatedById($userId)->latest()->first();
        $bankTransfer = BankTransferVoucher::whereCreatedById($userId)->latest()->first();
        $creditNote = CustomerCreditNote::whereCreatedById($userId)->latest()->first();
        $customerRefund = CustomerRefundVoucher::whereCreatedById($userId)->latest()->first();

        // JournalVoucher, VendorDebitNote,OtherBankReceipt, PettyCashVoucher.

        return [
            // 'requisition' => $requisition,
            'purchaseVoucher' => $purchaseVoucher,
            'vendorBankPayment' => $vendorBankPayment,
            'customerBankReceipt' => $customerBankReceipt,
            'otherBankVoucher' => $otherBankVoucher,
            'customerReceipt' => $customerReceipt,
            'taxPayment' => $taxPayment,
            'bankTransfer' => $bankTransfer,
            'creditNote' => $creditNote,
            'customerRefund' => $customerRefund,
        ];
    }

    public function getPendingVsCompletedChartData()
    {
        $userId = Auth::id();
        $requisition = PurchaseRequisition::whereCreatedById($userId)->whereStatus('APPROVE')->count();
        $purchaseVoucher = PurchaseVoucher::whereCreatedById($userId)->latest()->first();
        $vendorBankPayment = VendorBankPayment::whereCreatedById($userId)->latest()->first();
        $customerBankReceipt = CustomerBankReceipt::whereCreatedById($userId)->latest()->first();
        $otherBankVoucher = OtherBankPayment::whereCreatedById($userId)->latest()->first();
        $customerReceipt = Sale::whereCreatedById($userId)->latest()->first();
        $taxPayment = TaxPayment::whereCreatedById($userId)->latest()->first();
        $bankTransfer = BankTransferVoucher::whereCreatedById($userId)->latest()->first();
        $creditNote = CustomerCreditNote::whereCreatedById($userId)->latest()->first();
        $customerRefund = CustomerRefundVoucher::whereCreatedById($userId)->latest()->first();
    }
}
