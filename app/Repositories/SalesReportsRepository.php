<?php

namespace App\Repositories;

use App\Models\Sale;
use App\Models\CustomerCreditNote;
use App\Repositories\Interfaces\SalesReportsRepositoryInterface;

class SalesReportsRepository implements SalesReportsRepositoryInterface
{
    protected $modelMap;

    public function __construct(
        Sale $saleInvoiceModel,
        CustomerCreditNote $customerCreditNoteModel,
    ) {
        $this->modelMap = [
            'Sale' => $saleInvoiceModel,
            'CustomerCreditNote' => $customerCreditNoteModel,
        ];
    }

    public function salesJournals($modelType, array $data)
    {
        $type = request('type');
        $sale_id = request('sale_id');
        if (!array_key_exists($modelType, $this->modelMap)) {
            return [
                'success' => false,
                'message' => 'Sale Model you provided does not exist.'
            ];
        }
        $usingModel = $this->modelMap[$modelType];
        // getting data
        $sale_record =
            $usingModel
            ->when(request('sale_id'), function ($query, $sale_id) {
                return $query->where('id', $sale_id);
            })
            ->where('status', 'POSTED')
            ->when($type ?? null, function ($query, $type) use ($data) {
                if ($type === 'DAY') {
                    $query->whereDate('date', today());
                } elseif ($type === 'WEEK') {
                    $query->whereBetween('date', [
                        today()->subDays(6)->format('Y-m-d'),
                        today()->format('Y-m-d')
                    ]);
                } elseif ($type === 'MONTH') {
                    $query->whereBetween('date', [
                        today()->subDays(29)->format('Y-m-d'),
                        today()->format('Y-m-d')
                    ]);
                } elseif ($type === 'RANGE') {
                    if (!empty($data['from_date']) && !empty($data['to_date'])) {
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

        if (!$sale_record) {
            return [
                'success' => false,
                'message' => 'Sales report not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $sale_record
        ];
    }

    public function siBatchPrinting(array $data)
    {
        return Sale::whereBetween('id', [$data['from_si_id'], $data['to_si_id']])
            ->with([
                'customer.chartOfAccount',
                'saleChartOfAccount',
                'creator',
                'approved_by',
                'saleTaxes.tax.companyTaxAccount',
                'saleAdjustments.customerBankReceipt',
            ])
            ->get();
    }

    public function ccnBatchPrinting(array $data)
    {
        return CustomerCreditNote::whereBetween('id', [$data['from_ccn_id'], $data['to_ccn_id']])
            ->with([
                'customer.chartOfAccount', 
                'saleChartOfAccount',
                'creditNoteTaxes.tax.companyTaxAccount',
                'creditNoteTaxes.saleTax','sale',
                'createdBy',
                'approvedBy'
            ])
            ->get();
    }
}
