<?php

namespace App\Repositories;

use App\Models\CustomerBankReceipt;
use App\Models\OtherBankReceipt;
use App\Repositories\Interfaces\ReceiptsReportsRepositoryInterface;

class ReceiptsReportsRepository implements ReceiptsReportsRepositoryInterface
{
    protected $modelMap;
    public function __construct(
        CustomerBankReceipt $customerBankReceiptModel,
        OtherBankReceipt $otherBankReceiptModel)
    {
        $this->modelMap = [
            'CustomerBankReceipt' => $customerBankReceiptModel,
            'OtherBankReceipt' => $otherBankReceiptModel
        ];
    }

    public function receiptsJournals($modelType,array $data){
        $type = request('type');
        $receipt_id = request('receipt_id');
        if (!array_key_exists($modelType, $this->modelMap)) {
            return [
                'success' => false,
                'message' => 'Receipt Model you provided does not exist.'
            ];
        }
        $usingModel = $this->modelMap[$modelType];
        // getting data
        $receipt_record = 
        $usingModel
        ->when(request('receipt_id'), function ($query, $receipt_id) {
                return $query->where('id', $receipt_id);
        })
        ->where('status','POSTED')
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

        if(!$receipt_record){
            return [
            'success' => false,
            'message' => 'Receipts report not found.'
            ];
        }
        return [
                'success' => true,
                'data' => $receipt_record
        ];
    }

    

  
}
