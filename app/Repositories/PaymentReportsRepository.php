<?php

namespace App\Repositories;

use App\Models\BankTransferVoucher;
use App\Models\CustomerCreditNote;
use App\Models\CustomerRefundVoucher;
use App\Models\PaymentReports;
use App\Models\OtherBankPayment;
use App\Models\TaxPayment;
use App\Models\VendorBankPayment;
use App\Models\VendorDebitNote;
use App\Repositories\Interfaces\PaymentReportsRepositoryInterface;

class PaymentReportsRepository implements PaymentReportsRepositoryInterface
{
    protected $model;

    public function __construct(OtherBankPayment $model)
    {
        $this->model = $model;
    }

    public function obpBatchPrinting(array $data)
    {
        return $this->model
            ->whereBetween('id', [$data['from_obp_id'], $data['to_obp_id']])
            ->with([
                'otherBankReceiptItems.account',
                'bankAccount',
                'createdBy',
                'approvedBy',
            ])
            ->get();
    }

    public function vbpBatchPrinting(array $data)
    {
        return VendorBankPayment::whereBetween('id', [$data['from_vbp_id'], $data['to_vbp_id']])
            ->with([
                'pvVbpvs.pvVbpvTaxs.tax',
                'chequable',
                'pvVbpvs.purchaseVoucher.purchaseVoucherTaxes.tax',
                'chartOfAccount.customerAndVendors',
                'bankChartOfAccount',
                'vbpvTaxes.tax.vendorTaxAccount',
                'lessTaxChartOfAccount',
                'attachment',
                'creator',
                'approved_by'
            ])
            ->get();
    }

    public function vdnBatchPrinting(array $data)
    {
        return VendorDebitNote::whereBetween('id', [$data['from_vdn_id'], $data['to_vdn_id']])
            ->with([
                'vendorDebitNoteItems.account',
                'vendorDebitNoteItems.purchaseVoucherItem',
                'vendorAccount',
                'attachment',
                'createdBy',
                'approvedBy'
            ])
            ->get();
    }

    public function crvBatchPrinting(array $data)
    {
        return CustomerRefundVoucher::whereBetween('id', [$data['from_crv_id'], $data['to_crv_id']])
            ->with([
                'customer.chartOfAccount',
                'bankAccount',
                'chequable',
                'attachment',
                'createdBy',
                'approvedBy'
            ])
            ->get();
    }

    public function tpvBatchPrinting(array $data)
    {
        return TaxPayment::whereBetween('id', [$data['from_tpv_id'], $data['to_tpv_id']])
            ->with([
                'vbpvTpvTaxs.tax.vendorTaxAccount',
                'bank_account',
                'createdBy',
                'approved_by'
            ])
            ->get();
    }

    public function btvBatchPrinting(array $data)
    {
        return BankTransferVoucher::whereBetween('id', [$data['from_btv_id'], $data['to_btv_id']])
            ->with([
                'bankTransferVoucherItems.chartOfAccount',
                'createdBy',
                'approvedBy'
            ])
            ->get();
    }

    public function all()
    {
        return $this->model->all();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $model->update($data);
        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
