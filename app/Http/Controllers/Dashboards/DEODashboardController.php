<?php

namespace App\Http\Controllers\Dashboards;

use App\Http\Controllers\Controller;
use App\Models\BankTransferVoucher;
use App\Models\CustomerBankReceipt;
use App\Models\CustomerCreditNote;
use App\Models\CustomerRefundVoucher;
use App\Models\JournalVoucher;
use App\Models\OtherBankPayment;
use App\Models\OtherBankReceipt;
use App\Models\PettyCash;
use App\Models\PurchaseRequisition;
use App\Models\PurchaseVoucher;
use App\Models\Sale;
use App\Models\TaxPayment;
use App\Models\VendorBankPayment;
use App\Models\VendorDebitNote;
use Illuminate\Support\Facades\Auth;

class DEODashboardController extends Controller
{
    public function getPendingVouchersCount()
    {
        return [
            ...$this->getPendingVsCompletedChartData(),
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
        $journalVoucher = JournalVoucher::whereCreatedById($userId)->latest()->first();
        $vendorDebitNote = VendorDebitNote::whereCreatedById($userId)->latest()->first();
        $otherBankReceipt = OtherBankReceipt::whereCreatedById($userId)->latest()->first();
        $pettingCashVoucher = PettyCash::whereCreatedById($userId)->latest()->first();

        return [
            'purchaseVoucher' => $purchaseVoucher,
            'vendorBankPayment' => $vendorBankPayment,
            'customerBankReceipt' => $customerBankReceipt,
            'otherBankVoucher' => $otherBankVoucher,
            'customerReceipt' => $customerReceipt,
            'taxPayment' => $taxPayment,
            'bankTransfer' => $bankTransfer,
            'creditNote' => $creditNote,
            'customerRefund' => $customerRefund,
            'journalVoucher' => $journalVoucher,
            'vendorDebitNote' => $vendorDebitNote,
            'otherBankReceipt' => $otherBankReceipt,
            'pettingCashVoucher' => $pettingCashVoucher,
        ];
    }

    public function getModuleWiseCountingData()
    {
        $userId = Auth::id();
        $labels = [
            'Purchase Voucher',
            'Vendor Bank Payment',
            'Customer Bank Receipt',
            'Other Bank Payment',
            'Sale Invoice',
            'Tax Payment',
            'Bank Transfer Voucher',
            'Customer Credit Note',
            'Customer Refund',
            'Journal Voucher',
            'Vendor Debit Note',
            'Other Bank Receipt',
            'Petting Cash Voucher',
        ];

        $data = [
            PurchaseVoucher::whereCreatedById($userId)->count(),
            VendorBankPayment::whereCreatedById($userId)->count(),
            CustomerBankReceipt::whereCreatedById($userId)->count(),
            OtherBankPayment::whereCreatedById($userId)->count(),
            Sale::whereCreatedById($userId)->latest()->count(),
            TaxPayment::whereCreatedById($userId)->latest()->count(),
            BankTransferVoucher::whereCreatedById($userId)->count(),
            CustomerCreditNote::whereCreatedById($userId)->count(),
            CustomerRefundVoucher::whereCreatedById($userId)->count(),
            JournalVoucher::whereCreatedById($userId)->count(),
            VendorDebitNote::whereCreatedById($userId)->count(),
            OtherBankReceipt::whereCreatedById($userId)->count(),
            PettyCash::whereCreatedById($userId)->count(),
        ];

        return [
            'labels' => $labels,
            'values' => $data,
        ];
    }

    public function getPendingVsCompletedChartData()
    {
        $pending = 0;
        $completed = 0;
        $userId = Auth::id();

        // Check Purchase Requisitions where Type name Bank Transfer Voucher
        $baseQuery = PurchaseRequisition::whereCreatedById($userId)->whereHas('type', fn ($q) => $q->whereName('Bank Transfer Voucher'));
        $completed += $baseQuery->whereHas('bankTransferVouchers')->count();
        $pending += $baseQuery->doesntHave('bankTransferVouchers')->count();

        // Check Purchase Requisitions where Type name Project BOQ
        $baseQuery = PurchaseRequisition::whereCreatedById($userId)->whereHas('type', fn ($q) => $q->whereName('Project BOQs'));
        $completed += $baseQuery->whereHas('purchaseVoucher')->count();
        $pending += $baseQuery->doesntHave('purchaseVoucher')->count();

        // Check Purchase Requisitions where Type name Project Other
        $baseQuery = PurchaseRequisition::whereCreatedById($userId)->whereHas('type', fn ($q) => $q->whereName('Project Others'));
        $completed += $baseQuery->whereHas('otherBankPaymentVoucher')->count();
        $pending += $baseQuery->doesntHave('otherBankPaymentVoucher')->count();

        // Check Purchase Requisitions where Type name Vendor Project Others
        $baseQuery = PurchaseRequisition::whereCreatedById($userId)->whereHas('type', fn ($q) => $q->whereName('Vendor Project Others'));
        $completed += $baseQuery->whereHas('purchaseVoucher', fn ($q) => $q->whereHas('pvVbpvs'))->count();
        $pending += $baseQuery->whereDoesntHave('purchaseVoucher', fn ($q) => $q->doesntHave('pvVbpvs'))->count();

        // Check Purchase Requisitions where Type name Vendor Others
        $baseQuery = PurchaseRequisition::whereCreatedById($userId)->whereHas('type', fn ($q) => $q->whereName('Vendor Others'));
        $completed += $baseQuery->whereHas('purchaseVoucher', fn ($q) => $q->whereHas('pvVbpvs'))->count();
        $pending += $baseQuery->whereDoesntHave('purchaseVoucher', fn ($q) => $q->doesntHave('pvVbpvs'))->count();

        // Check Purchase Requisitions where Type name Others
        $baseQuery = PurchaseRequisition::whereCreatedById($userId)->whereHas('type', fn ($q) => $q->whereName('Others'));
        $completed += $baseQuery->whereHas('otherBankPaymentVoucher')->count();
        $pending += $baseQuery->doesntHave('otherBankPaymentVoucher')->count();

        return [
            'completed' => $completed,
            'pending' => $pending,
        ];
    }
}
