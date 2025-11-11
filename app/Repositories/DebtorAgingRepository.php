<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\DebtorAgingInterface;
use App\Models\Sale;
use App\Models\CustomerAndVendor;

class DebtorAgingRepository implements DebtorAgingInterface
{
    protected $model;

    public function __construct(ChartOfAccount $model)
    {
        $this->model = $model;
    }

    public function details(array $data=null)
    {
            $today = now();

            $customers = CustomerAndVendor::where('type', 'CUSTOMER')
                ->with(['sales' => function ($salesQuery) use ($today) {
                    $salesQuery->where('status', 'POSTED')
                        ->with(['saleCustomerBankReceipts' => function ($receiptQuery) {
                            $receiptQuery
                                ->select(
                                    'sale_customer_bank_receipts.sale_invoice_id',
                                    'sale_customer_bank_receipts.customer_bank_receipt_id',
                                    DB::raw('SUM(sale_customer_bank_receipts.amount) as total_amount')
                                )
                                ->join('customer_bank_receipts', 'customer_bank_receipts.id', '=', 'sale_customer_bank_receipts.customer_bank_receipt_id')
                                ->where('customer_bank_receipts.status', 'POSTED')
                                ->groupBy(
                                    'sale_customer_bank_receipts.sale_invoice_id',
                                    'sale_customer_bank_receipts.customer_bank_receipt_id'
                                )
                                ->with(['customerBankReceipt:id,code,date']);
                        },'creditNotes'=>function($query){
                            $query->whereStatus('POSTED');
                        }]);
                }])
                ->whereHas('sales')
                ->get();

            $customers->each(function ($customer) use ($today) {
                $customer_remaining_balance = 0;
                $customer->sales = $customer->sales->filter(function ($sale) use ($today) {

                    //Total Amount paid via Customer Bank receipts
                    $totalPaid = $sale->saleCustomerBankReceipts->sum('total_amount') ?? 0;

                    //Total Amount of credit notes issued
                    $totalCreditNotes = $sale->creditNotes->sum('total_amount') ?? 0;

                    //Calculate remaining Balance of Sale Invoice
                    $remainingBalance = $sale->total_amount - $totalPaid - $totalCreditNotes;

                    $sale->setAttribute('remaining_balance', $remainingBalance);

                    if ($remainingBalance <= 0) return false;

                    $saleDate = \Carbon\Carbon::parse($sale->date)->startOfDay();
                    $todayDate = $today->startOfDay();
                    $daysOverdue = $saleDate->diffInDays($todayDate, false);

                    Log::info($sale->date);
                    Log::info($daysOverdue);

                    $aging = [
                        'current' => 0,
                        '1_30' => 0,
                        '31_45' => 0,
                        '46_60' => 0,
                        'over_60' => 0,
                    ];

                    if ($daysOverdue == 0) $aging['current'] = $remainingBalance;
                    elseif ($daysOverdue >= 1 && $daysOverdue <= 30) $aging['1_30'] = $remainingBalance;
                    elseif ($daysOverdue >= 31 && $daysOverdue <= 45) $aging['31_45'] = $remainingBalance;
                    elseif ($daysOverdue >= 46 && $daysOverdue <= 60) $aging['46_60'] = $remainingBalance;
                    elseif ($daysOverdue > 60) $aging['over_60'] = $remainingBalance;

                    $sale->setAttribute('aging', $aging);
                    return true;
                })->values();

                //Set accumulated remaining balance of each customer
                $customer->sales->map(function($sale) use(&$customer_remaining_balance){
                    $customer_remaining_balance += $sale->remaining_balance;
                });

                $customer->setAttribute('customer_remaining_balace', $customer_remaining_balance);
            });
            return $customers;
    }

    public function summary(array $data = null)
    {
        $today = \Carbon\Carbon::now();

        $unpaidExpr = <<<SQL
            (
                sales.total_amount
                - COALESCE((
                    SELECT SUM(sale_customer_bank_receipts.amount)
                    FROM sale_customer_bank_receipts
                    JOIN customer_bank_receipts
                        ON customer_bank_receipts.id = sale_customer_bank_receipts.customer_bank_receipt_id
                    WHERE customer_bank_receipts.status = 'POSTED'
                    AND sale_customer_bank_receipts.sale_invoice_id = sales.id
                ), 0)
                - COALESCE((
                    SELECT SUM(customer_credit_notes.total_amount)
                    FROM customer_credit_notes
                    WHERE customer_credit_notes.sale_id = sales.id
                    AND customer_credit_notes.status = 'POSTED'
                ), 0)
            )
        SQL;

        // Correlated subquery to get credit_days for current customer’s chartOfAccount
        $creditDaysExpr = <<<SQL
            (SELECT chart_of_accounts.credit_days
            FROM chart_of_accounts
            WHERE chart_of_accounts.id = customer_and_vendors.chart_of_account_id)
        SQL;

        // Correlated subquery to get credit_limit for current customer’s chartOfAccount
        $creditLimitExpr = <<<SQL
            (SELECT chart_of_accounts.credit_limit
            FROM chart_of_accounts
            WHERE chart_of_accounts.id = customer_and_vendors.chart_of_account_id)
        SQL;

        $customers = CustomerAndVendor::companyFilter()
            ->with(['chartOfAccount:id,credit_limit,credit_days'])
            ->where('type', 'CUSTOMER')

            ->withSum(['sales as total_sales_amount' => function ($query) {
                $query->where('status', 'POSTED');
            }], 'total_amount')

            // Total unpaid (pending or partially paid, and overdue beyond credit_days)
            ->withSum(['sales as total_unpaid_amount' => function ($query) use ($unpaidExpr, $today, $creditDaysExpr) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr");
            }], DB::raw($unpaidExpr))

            // Aging current (0 days overdue but beyond credit_days)
            ->withSum(['sales as range_current' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr")
                    ->where(DB::raw("DATEDIFF('$today', sales.date)"), 0);
            }], DB::raw($unpaidExpr))

            // Aging 1–30 days overdue
            ->withSum(['sales as range_1_30' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr")
                    ->whereBetween(DB::raw("DATEDIFF('$today', sales.date)"), [1, 30]);
            }], DB::raw($unpaidExpr))

            // Aging 31–45 days overdue
            ->withSum(['sales as range_31_45' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr")
                    ->whereBetween(DB::raw("DATEDIFF('$today', sales.date)"), [31, 45]);
            }], DB::raw($unpaidExpr))

            // Aging 46–60 days overdue
            ->withSum(['sales as range_46_60' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    ->whereRaw("DATEDIFF('$today', sales.date) > $creditDaysExpr")
                    ->whereBetween(DB::raw("DATEDIFF('$today', sales.date)"), [46, 60]);
            }], DB::raw($unpaidExpr))

            // Aging over 60 days overdue
            ->withSum(['sales as range_over' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr")
                    ->where(DB::raw("DATEDIFF('$today', sales.date)"), '>', 60);
            }], DB::raw($unpaidExpr))

            // Total Credit Note Amount
            ->withSum(['sales as total_credit_note_amount' => function ($query) {
                $query->where('sales.status', 'POSTED')
                    ->join('customer_credit_notes', 'customer_credit_notes.sale_id', '=', 'sales.id')
                    ->where('customer_credit_notes.status', 'POSTED');
            }], 'customer_credit_notes.total_amount')

            // Check if Total unpaid Amount > Credit Limit defind in Chart of account
            ->havingRaw("COALESCE(total_unpaid_amount, 0) > $creditLimitExpr")

            // Moreover, Total Unpaid amount is > zero
            ->havingRaw('COALESCE(total_unpaid_amount, 0) > 0')
            ->get();

        return $customers;
    }

}
