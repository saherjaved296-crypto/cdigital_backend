<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use App\Models\CustomerAndVendor;
use App\Models\Sale;
use App\Repositories\Interfaces\CustomerInvoicesReportRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CustomerInvoicesReportRepository implements CustomerInvoicesReportRepositoryInterface
{
    protected $model;

    public function __construct(ChartOfAccount $model)
    {
        $this->model = $model;
    }

    public function overdueInvoices(?array $data = null)
    {

        $customers = $this->getCustomersWithInvoices($data);

        // Filter invoices based on credit days
        $customers->each(function ($customer) {
            $creditDays = $customer->chartOfAccount->credit_days ?? 0;

            $customer->sales = $customer->sales->filter(function ($sale) use ($creditDays) {
                $saleDate = Carbon::parse($sale->date)->startOfDay(); // normalize time
                $today = now()->startOfDay();
                $diff = $today->diffInDays($saleDate, true);
                $sale->date_due = $creditDays > 0 ? $saleDate->addDays($creditDays)->format('Y-m-d') : $saleDate->format('Y-m-d');
                $sale->credit_days = $creditDays;
                // Log::info("credit days: {$creditDays}, diff: {$diff}, sale date: {$sale->date}");

                if ($creditDays === 0) {
                    return $diff >= 0;
                } elseif ($creditDays > 0) {
                    return $diff > $creditDays;
                }
            })->values();
        });

        // Compute total_remaining_amount/balance for each customer
        $customers->each(function ($customer) {
            $customer->total_remaining = $customer->sales->sum(function ($sale) {
                return $sale->remaining_amount;
            });
        });

        // Filter out customer which have zero remaining balance
        $customers = $customers->filter(function ($customer) {
            return $customer->total_remaining > 0;
        })->values();

        // Sort by Remaining Balance (Desc)
        $customers = $customers->sortByDesc('total_remaining')->values();

        return $customers;
    }

    public function overdueCreditLimitInvoices(?array $data = null)
    {
        $customers = $this->getCustomersWithInvoices($data);

        // Filter invoices based on credit days
        $customers->each(function ($customer) {
            $creditDays = $customer->chartOfAccount->credit_days ?? 0;

            $customer->sales = $customer->sales->filter(function ($sale) use ($creditDays) {
                $saleDate = Carbon::parse($sale->date)->startOfDay(); // normalize time
                $today = now()->startOfDay();
                $diff = $today->diffInDays($saleDate, true);
                $sale->date_due = $creditDays > 0 ? $saleDate->addDays($creditDays)->format('Y-m-d') : $saleDate->format('Y-m-d');
                $sale->credit_days = $creditDays;
                // Log::info("credit days: {$creditDays}, diff: {$diff}, sale date: {$sale->date}");

                if ($creditDays === 0) {
                    return $diff >= 0;
                } elseif ($creditDays > 0) {
                    return $diff > $creditDays;
                }
            })->values();
        });

        // Compute total_remaining_amount/balance for each customer
        $customers->each(function ($customer) {
            $customer->total_remaining = $customer->sales->sum(function ($sale) {
                return $sale->remaining_amount;
            });
            $customer->total_sale_amount = $customer->sales->sum(function ($sale) {
                return $sale->total_amount;
            });
        });

        // Filter out customer which have zero remaining balance or remaining balance less than credit limit
        $customers = $customers->filter(function ($customer) {
            $creditLimit = $customer->chartOfAccount->credit_limit ?? 0;

            return ($customer->total_remaining > 0) && ($customer->total_remaining > $creditLimit);
        })->values();

        $customers = $customers->sortByDesc('total_remaining')->values();

        return $customers;
    }

    public function topTenOverdueCreditLimitInvoices(?array $data = null)
    {
        $customers = $this->overdueCreditLimitInvoices($data)->sortByDesc('total_sale_amount')->take(10)->values();

        return $customers;
    }

    private function getCustomersWithInvoices(?array $data = null)
    {
        $filters = collect($data);
        $today = now();
        $customers = CustomerAndVendor::customer()
            ->with(['sales' => function ($salesQuery) use ($filters) {
                $salesQuery->posted()
                    ->filterByDate($filters, 'date')
                    ->withSum('postedSaleCustomerBankReceipts as receipts', 'amount')
                    ->withSum('creditNotes as credit_notes_amount', 'total_amount');
            }, 'chartOfAccount:id,credit_days,credit_limit'])
            ->whereHas('sales')
            ->select('id', 'name', 'chart_of_account_id')
            ->get();

        return $customers;
    }
}
