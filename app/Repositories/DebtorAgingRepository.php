<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\DebtorAgingInterface;
use App\Models\Sale;
use App\Models\CustomerAndVendor;
use Carbon\Carbon;

class DebtorAgingRepository implements DebtorAgingInterface
{
    protected $model;

    public function __construct(ChartOfAccount $model)
    {
        $this->model = $model;
    }

    public function details(array $data = null)
    {
            $filters = collect($data);
            $today = now();

            $customers = CustomerAndVendor::select('id', 'name', 'chart_of_account_id')
                ->when($filters->get('customer_id'), fn($query, $customer_id) => $query->whereId($customer_id))
                ->where('type', 'CUSTOMER')
                ->with(['chartOfAccount', 'sales' => function ($salesQuery) use ($today, $filters) {
                    $salesQuery->select('id','amount','total_amount','total_tax_amount','paid_amount','code','customer_id','status','date')
                        ->filterByDate($filters, 'date')
                        ->where('status', 'POSTED')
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
                            $query->select('id', 'code', 'date', 'total_amount', 'sale_id')->whereStatus('POSTED');
                        }]);
                }])
                ->whereHas('sales')
                ->orderBy('name')
                ->get();

            $customers->each(function ($customer) use ($today) {
                $customer_remaining_balance = 0;
                $creditDays = intval($customer->chartOfAccount->credit_days ?? 0);
                $creditLimit = floatval( $customer->chartOfAccount->credit_limit ?? 0);
                $customer->sales = $customer->sales->filter(function ($sale) use ($today, $creditDays, $creditLimit) {

                    //Total Amount paid via Customer Bank receipts
                    $totalPaid = $sale->saleCustomerBankReceipts->sum('total_amount') ?? 0;

                    //Total Amount of credit notes issued
                    $totalCreditNotes = $sale->creditNotes->sum('total_amount') ?? 0;

                    //Calculate remaining Balance of Sale Invoice
                    $remainingBalance = $sale->total_amount - $totalPaid - $totalCreditNotes;

                    if ($remainingBalance <= 0) return false;

                    // filter out sales within credit limit of Chart of account
                    if($remainingBalance <= $creditLimit) return false;

                    $saleDate = Carbon::parse($sale->date)->startOfDay();
                    $todayDate = $today->startOfDay();
                    $saleAge = intval( $saleDate->diffInDays($todayDate, false));

                    //filter out sales within credit days of Chart of Account
                    if ($saleAge < $creditDays) {
                        Log::info('removing sale id '.$sale->id.' due to within credit days. saleAge :'.$saleAge.' credit days :'.$creditDays);
                        return false;
                    }

                    $aging = [
                        'current' => 0,
                        '1_30' => 0,
                        '31_45' => 0,
                        '46_60' => 0,
                        'over_60' => 0,
                    ];

                    if ($saleAge == 0) $aging['current'] = $remainingBalance;
                    elseif ($saleAge >= 1 && $saleAge <= 30) $aging['1_30'] = $remainingBalance;
                    elseif ($saleAge >= 31 && $saleAge <= 45) $aging['31_45'] = $remainingBalance;
                    elseif ($saleAge >= 46 && $saleAge <= 60) $aging['46_60'] = $remainingBalance;
                    elseif ($saleAge > 60) $aging['over_60'] = $remainingBalance;

                    $sale->setAttribute('remaining_balance', $remainingBalance);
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
        $today = Carbon::now();
        $filters = collect($data);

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

            ->withSum(['sales as total_sales_amount' => function ($query) use($filters) {
                $query->where('status', 'POSTED')
                ->filterByDate($filters, 'date');
            }], 'total_amount')

            // Total unpaid (pending or partially paid, and overdue beyond credit_days)
            ->withSum(['sales as total_unpaid_amount' => function ($query) use ($unpaidExpr, $today, $creditDaysExpr, $filters) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    ->filterByDate($filters, 'date')
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr");
            }], DB::raw($unpaidExpr))

            // Aging current (0 days overdue but beyond credit_days)
            ->withSum(['sales as range_current' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr, $filters) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    ->filterByDate($filters, 'date')
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr")
                    ->where(DB::raw("DATEDIFF('$today', sales.date)"), 0);
            }], DB::raw($unpaidExpr))

            // Aging 1–30 days overdue
            ->withSum(['sales as range_1_30' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr, $filters) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    ->filterByDate($filters, 'date')
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr")
                    ->whereBetween(DB::raw("DATEDIFF('$today', sales.date)"), [1, 30]);
            }], DB::raw($unpaidExpr))

            // Aging 31–45 days overdue
            ->withSum(['sales as range_31_45' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr, $filters) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    ->filterByDate($filters, 'date')
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr")
                    ->whereBetween(DB::raw("DATEDIFF('$today', sales.date)"), [31, 45]);
            }], DB::raw($unpaidExpr))

            // Aging 46–60 days overdue
            ->withSum(['sales as range_46_60' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr, $filters) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    ->filterByDate($filters, 'date')
                    ->whereRaw("DATEDIFF('$today', sales.date) > $creditDaysExpr")
                    ->whereBetween(DB::raw("DATEDIFF('$today', sales.date)"), [46, 60]);
            }], DB::raw($unpaidExpr))

            // Aging over 60 days overdue
            ->withSum(['sales as range_over' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr, $filters) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    ->filterByDate($filters, 'date')
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr")
                    ->where(DB::raw("DATEDIFF('$today', sales.date)"), '>', 60);
            }], DB::raw($unpaidExpr))

            // Append Total Credit Note Amount with Sale
            ->withSum(['sales as total_credit_note_amount' => function ($query) use($filters){
                $query->where('sales.status', 'POSTED')
                    ->filterByDate($filters, 'date')
                    ->join('customer_credit_notes', 'customer_credit_notes.sale_id', '=', 'sales.id')
                    ->where('customer_credit_notes.status', 'POSTED');
            }], 'customer_credit_notes.total_amount')

            // Check if Total unpaid Amount > Credit Limit defind in Chart of account
            ->havingRaw("COALESCE(total_unpaid_amount, 0) > $creditLimitExpr")

            // Moreover, Total Unpaid amount is > zero
            ->havingRaw('COALESCE(total_unpaid_amount, 0) > 0')
            ->orderBy('name')
            ->get();

        return $customers;
    }

}
