<?php

namespace App\Repositories;

use App\Models\TransactionDetail;
use App\Repositories\Interfaces\PaymentReportsRepositoryInterface;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PaymentReportsRepository implements PaymentReportsRepositoryInterface
{
    protected $model;

    public function __construct(TransactionDetail $model)
    {
        $this->model = $model;
    }

    public function payment_report_bank_wise(array $data)
    {
        $type = request('type');
        $payment_report_bank_wise = 
        $this->model
        ->with('transaction.transactionable','chartOfAccount')
        ->where('chart_of_account_id',request('bank_account_id'))
        ->where('type','CREDIT')
        ->whereHas('transaction', function ($query) use ($type,$data) {
            $query->when($type ?? null, function ($query, $type) use ($data) {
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
            });
        })
        ->get();

        if(!$payment_report_bank_wise){
            return [
            'success' => false,
            'message' => 'Payment report Bank wise not found.'
            ];
        }
        return [
                'success' => true,
                'data' => $payment_report_bank_wise
        ];
    }

    public function payment_report_supplier_wise(array $data){
         $type = request('type');
        $payment_report_supplier_wise = 
        $this->model
        ->with('transaction.transactionable','chartOfAccount')
        ->where('chart_of_account_id',request('vendor_account_id'))
        ->where('type','DEBIT')
        ->whereHas('transaction', function ($query) use ($type,$data) {
            $query->when($type ?? null, function ($query, $type) use ($data) {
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
            });
        })
        ->get();

        if(!$payment_report_supplier_wise){
            return [
            'success' => false,
            'message' => 'Payment report Supplier wise not found.'
            ];
        }
        return [
                'success' => true,
                'data' => $payment_report_supplier_wise
        ];
    }
}
