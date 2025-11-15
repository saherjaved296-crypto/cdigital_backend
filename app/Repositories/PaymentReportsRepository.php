<?php

namespace App\Repositories;

use App\Models\BankTransferVoucher;
use App\Models\CustomerRefundVoucher;
use App\Models\OtherBankPayment;
use App\Models\TaxPayment;
use App\Models\TransactionDetail;
use App\Models\VendorBankPayment;
use App\Models\VendorDebitNote;
use App\Repositories\Interfaces\PaymentReportsRepositoryInterface;

class PaymentReportsRepository implements PaymentReportsRepositoryInterface
{
    protected $model;

    protected $modelMap;

    public function __construct(
        TransactionDetail $model,
        OtherBankPayment $otherBankPaymentModel,
        VendorBankPayment $vendorBankPaymentModel,
        CustomerRefundVoucher $customerRefundVoucherModel,
        TaxPayment $taxPaymentModel,
        BankTransferVoucher $bankTransferVoucherModel
    ) {
        $this->model = $model;
        $this->modelMap = [
            'OtherBankPayment' => $otherBankPaymentModel,
            'VendorBankPayment' => $vendorBankPaymentModel,
            'CustomerRefundVoucher' => $customerRefundVoucherModel,
            'TaxPayment' => $taxPaymentModel,
            'BankTransferVoucher' => $bankTransferVoucherModel,
        ];
    }

    public function payment_report_bank_wise(array $data)
    {
        $filters = ['filterBy' => 'Bank', ...$data];
        $vendorBankPayments = $this->getVendorBankPayments($filters);
        $otherBankPayments = $this->getOtherBankPayments($filters);
        // $bankTransfers = $this->getBankTransfers($filters);
        // $customerRefunds = $this->getCustomerRefunds($filters);

        $reportData = collect([
            'vendorBankPayments' => $vendorBankPayments,
            'otherBankPayments' => $otherBankPayments,
        ]);

        return $this->returnResponse($reportData, 'No Bank wise Payment Detail found');
    }

    private function getVendorBankPayments($filters)
    {
        return VendorBankPayment::posted()
            ->filterByDate($filters)
            ->when($filters['filterBy'] === 'Bank', function ($query) use ($filters) {
                $query->whereBankAccountId($filters['bank_account_id']);
            })
            ->with(['bankChartOfAccount:id,name', 'transaction' => function ($query) {
                $query->with(['transaction_detail' => function ($q) {
                    $q->with('chartOfAccount:id,name')
                        ->select('id', 'transaction_id', 'amount', 'type', 'chart_of_account_id');
                }])->select('id', 'transactionable_id', 'transactionable_type');
            }])->select('id', 'date', 'code', 'bank_account_id')
            ->get();
    }

    private function getOtherBankPayments($filters)
    {
        return OtherBankPayment::posted()
            ->filterByDate($filters)
            ->when($filters['filterBy'] === 'Bank', function ($query) use ($filters) {
                $query->whereBankAccountId($filters['bank_account_id']);
            })
            ->with(['bank_account', 'transaction' => function ($query) {
                $query->with(['transaction_detail' => function ($q) {
                    $q->with('chartOfAccount:id,name')
                        ->select('id', 'transaction_id', 'amount', 'type', 'chart_of_account_id');
                }])->select('id', 'transactionable_id', 'transactionable_type');
            }])->select('id', 'date', 'code', 'bank_account_id')
            ->get();
    }

    private function getCustomerRefunds($filters)
    {
        return CustomerRefundVoucher::posted()
            ->filterByDate($filters)
            ->with(['bankAccount:id,name', 'transaction' => function ($query) {
                $query->with(['transaction_detail' => function ($q) {
                    $q->with('chartOfAccount:id,name')
                        ->select('id', 'transaction_id', 'amount', 'type', 'chart_of_account_id');
                }])->select('id', 'transactionable_id', 'transactionable_type');
            }])->select('id', 'date', 'code', 'bank_account_id')
            ->get();
    }

    private function getBankTransfers($filters)
    {
        return BankTransferVoucher::posted()
            ->filterByDate($filters)
            ->with(['bankTransferVoucherItems.chartOfAccount'])
            ->get();
    }

    public function payment_report_supplier_wise(array $data)
    {
        $type = request('type');
        $payment_report_supplier_wise =
        $this->model
            ->with('transaction.transactionable', 'chartOfAccount')
            ->where('chart_of_account_id', request('vendor_account_id'))
            ->where('type', 'DEBIT')
            ->whereHas('transaction', function ($query) use ($type, $data) {
                $query->when($type ?? null, function ($query, $type) use ($data) {
                    if ($type === 'DAY') {
                        $query->whereDate('date', today());
                    } elseif ($type === 'WEEK') {
                        $query->whereBetween('date', [
                            today()->subDays(6)->format('Y-m-d'),
                            today()->format('Y-m-d'),
                        ]);
                    } elseif ($type === 'MONTH') {
                        $query->whereBetween('date', [
                            today()->subDays(29)->format('Y-m-d'),
                            today()->format('Y-m-d'),
                        ]);
                    } elseif ($type === 'RANGE') {
                        if (! empty($data['from_date']) && ! empty($data['to_date'])) {
                            $fromDate = formatDateYmd($data['from_date']);
                            $toDate = formatDateYmd($data['to_date']);
                            $query->whereBetween('date', [$fromDate, $toDate]);
                        }
                    }
                });
            })
            ->get();

        if (! $payment_report_supplier_wise) {
            return [
                'success' => false,
                'message' => 'Payment report Supplier wise not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $payment_report_supplier_wise,
        ];
    }

    public function paymentJournals($modelType, array $data)
    {
        $type = request('type');
        $payment_id = request('payment_model_id');
        if (! array_key_exists($modelType, $this->modelMap)) {
            return [
                'success' => false,
                'message' => 'Payment Model you provided does not exist.',
            ];
        }
        $usingModel = $this->modelMap[$modelType];
        // getting data
        $payment_record =
        $usingModel
            ->when(request('payment_model_id'), function ($query, $payment_model_id) {
                return $query->where('id', $payment_model_id);
            })
            ->where('status', 'POSTED')
            ->when($type ?? null, function ($query, $type) use ($data) {
                if ($type === 'DAY') {
                    $query->whereDate('date', today());
                } elseif ($type === 'WEEK') {
                    $query->whereBetween('date', [
                        today()->subDays(6)->format('Y-m-d'),
                        today()->format('Y-m-d'),
                    ]);
                } elseif ($type === 'MONTH') {
                    $query->whereBetween('date', [
                        today()->subDays(29)->format('Y-m-d'),
                        today()->format('Y-m-d'),
                    ]);
                } elseif ($type === 'RANGE') {
                    if (! empty($data['from_date']) && ! empty($data['to_date'])) {
                        $fromDate = formatDateYmd($data['from_date']);
                        $toDate = formatDateYmd($data['to_date']);
                        $query->whereBetween('date', [$fromDate, $toDate]);
                    }
                }
            })
            ->whereHas('transaction', function ($query) {
                $query->whereNotNull('id');
            })
            ->with('transaction.transaction_detail.chartOfAccount')
            ->get();

        if (! $payment_record) {
            return [
                'success' => false,
                'message' => 'Payment report not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $payment_record,
        ];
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
                'approved_by',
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
                'approvedBy',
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
                'approvedBy',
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
                'approved_by',
            ])
            ->get();
    }

    public function btvBatchPrinting(array $data)
    {
        return BankTransferVoucher::whereBetween('id', [$data['from_btv_id'], $data['to_btv_id']])
            ->with([
                'bankTransferVoucherItems.chartOfAccount',
                'createdBy',
                'approvedBy',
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

    private function returnResponse($reportData, $message)
    {
        if (! $reportData) {
            return [
                'success' => false,
                'message' => $message,
            ];
        }

        return [
            'success' => true,
            'data' => $reportData,
        ];
    }
}
