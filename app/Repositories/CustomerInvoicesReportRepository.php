<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\Sale;
use App\Models\ChartOfAccount;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\CustomerInvoicesReportRepositoryInterface;
use App\Models\CustomerAndVendor;

class CustomerInvoicesReportRepository implements CustomerInvoicesReportRepositoryInterface
{
    protected $model;

    public function __construct(ChartOfAccount $model)
    {
        $this->model = $model;
    }

    public function overdueInvoices(array $data = null)
    {
            $filters = collect($data);
            $today = now();
            $customers = CustomerAndVendor::customer()
            ->with(['sales'=>function($salesQuery) use($filters){
                $salesQuery->posted()
                ->filterByDate($filters, 'date')
                ->withSum('postedSaleCustomerBankReceipts as receipts', 'amount')
                ->withSum('creditNotes as credit_notes_amount', 'amount');
            }, 'chartOfAccount:id,credit_days,credit_limit'])
            ->whereHas('sales')
            ->select('id', 'name', 'chart_of_account_id')
            ->get();


            $customers->each(function ($customer) {
                $creditDays = $customer->chartOfAccount->credit_days ?? 0;

                $customer->sales = $customer->sales->filter(function ($sale) use ($creditDays) {
                    $saleDate = Carbon::parse($sale->date)->startOfDay(); // normalize time
                    $today = now()->startOfDay();
                    $diff = $today->diffInDays($saleDate, true);
                    $sale->date_due =  $creditDays > 0? $saleDate->addDays($creditDays)->format('Y-m-d'): $saleDate->format('Y-m-d');
                    $sale->credit_days = $creditDays;
                    // Log::info("credit days: {$creditDays}, diff: {$diff}, sale date: {$sale->date}");

                    if($creditDays===0){
                        return $diff >=0;
                    }else if($creditDays > 0){
                        return $diff > $creditDays;
                    }
                })->values();
            });

            // Compute total_remaining for each customer
            $customers->each(function ($customer) {
                $customer->total_remaining = $customer->sales->sum(function ($sale) {
                    return $sale->remaining_amount;
                });
            });

            $customers = $customers->filter(function($customer){
                return $customer->total_remaining > 0;
            })->values();

            return $customers;
    }

    public function overdueCreditLimitInvoices(array $data = null)
    {
        $today = Carbon::now();
        $filters = collect($data);
        return $customers;
    }

}
