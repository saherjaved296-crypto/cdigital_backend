<?php

namespace App\Repositories;

use App\Models\JournalVoucher;
use App\Models\PettyCash;
use App\Repositories\Interfaces\GLReportsRepositoryInterface;

class GLReportsRepository implements GLReportsRepositoryInterface
{
    protected $modelMap;

    public function __construct(
        JournalVoucher $journalVoucherModel,
        PettyCash $pettyCashModel)
    {
        $this->modelMap = [
            'JournalVoucher' => $journalVoucherModel,
            'PettyCash' => $pettyCashModel
        ];
    }

    public function GLJournals($modelType,array $data){
        $type = request('type');
        $gl_id = request('gl_id');
        if (!array_key_exists($modelType, $this->modelMap)) {
            return [
                'success' => false,
                'message' => 'GL Model you provided does not exist.'
            ];
        }
        $usingModel = $this->modelMap[$modelType];
        // getting data
        $gl_record = 
        $usingModel
        ->when(request('gl_id'), function ($query, $gl_id) {
                return $query->where('id', $gl_id);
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

        if(!$gl_record){
            return [
            'success' => false,
            'message' => 'GL report not found.'
            ];
        }
        return [
                'success' => true,
                'data' => $gl_record
        ];
    }

   
}
