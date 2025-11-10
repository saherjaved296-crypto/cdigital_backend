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

    public function details(array $data=null){
            return ['success'=>'details'];
    }

    // public function summary(array $data = null)
    // {
    //     $today = \Carbon\Carbon::now();

    //     // Subquery that calculates unpaid amount for each sale
    //     $unpaidExpr = <<<SQL
    //         (sales.total_amount - COALESCE((
    //             SELECT SUM(sale_customer_bank_receipts.amount)
    //             FROM sale_customer_bank_receipts
    //             JOIN customer_bank_receipts
    //                 ON customer_bank_receipts.id = sale_customer_bank_receipts.customer_bank_receipt_id
    //             WHERE customer_bank_receipts.status = 'POSTED'
    //             AND sale_customer_bank_receipts.sale_invoice_id = sales.id
    //         ), 0))
    //     SQL;

    //     $customers = CustomerAndVendor::companyFilter()
    //         ->with(['chartOfAccount:id,credit_limit,credit_days'])
    //         ->where('type', 'CUSTOMER')
    //         ->withSum(['sales as total_sales_amount' => function ($query) {
    //             $query->where('status', 'POSTED');
    //         }], 'total_amount')
    //         // Total unpaid (pending or partially paid)
    //         ->withSum(['sales as total_unpaid_amount' => function ($query) use ($unpaidExpr) {
    //             $query->where('status', 'POSTED');
    //             $query->whereRaw("$unpaidExpr > 0");
    //         }], DB::raw($unpaidExpr))

    //         // Aging 0
    //         ->withSum(['sales as range_current' => function ($query) use ($today, $unpaidExpr) {
    //             $query->where('status', 'POSTED');
    //             $query->whereRaw("$unpaidExpr > 0")
    //                 ->where(DB::raw("DATEDIFF('$today', date)"), 0);
    //         }], DB::raw($unpaidExpr))

    //         // Aging 1–30
    //         ->withSum(['sales as range_1_30' => function ($query) use ($today, $unpaidExpr) {
    //             $query->where('status', 'POSTED');
    //             $query->whereRaw("$unpaidExpr > 0")
    //                 ->whereBetween(DB::raw("DATEDIFF('$today', date)"), [1, 30]);
    //         }], DB::raw($unpaidExpr))

    //         // Aging 31–45
    //         ->withSum(['sales as range_31_45' => function ($query) use ($today, $unpaidExpr) {
    //             $query->where('status', 'POSTED');
    //             $query->whereRaw("$unpaidExpr > 0")
    //                 ->whereBetween(DB::raw("DATEDIFF('$today', date)"), [31, 45]);
    //         }], DB::raw($unpaidExpr))

    //         // Aging 46–60
    //         ->withSum(['sales as range_46_60' => function ($query) use ($today, $unpaidExpr) {
    //             $query->where('status', 'POSTED');
    //             $query->whereRaw("$unpaidExpr > 0")
    //                 ->whereBetween(DB::raw("DATEDIFF('$today', date)"), [46, 60]);
    //         }], DB::raw($unpaidExpr))

    //         // Aging over 60
    //         ->withSum(['sales as range_over' => function ($query) use ($today, $unpaidExpr) {
    //             $query->where('status', 'POSTED');
    //             $query->whereRaw("$unpaidExpr > 0")
    //                 ->where(DB::raw("DATEDIFF('$today', date)"), '>', 60);
    //         }], DB::raw($unpaidExpr))

    //         // Filter: only customers that actually have unpaid balances
    //         ->havingRaw('COALESCE(total_unpaid_amount, 0) > 0')
    //         ->get();

    //     return $customers;
    // }


    public function summary(array $data = null)
    {
        $today = \Carbon\Carbon::now();

        // Subquery for unpaid amount calculation
        $unpaidExpr = <<<SQL
            (sales.total_amount - COALESCE((
                SELECT SUM(sale_customer_bank_receipts.amount)
                FROM sale_customer_bank_receipts
                JOIN customer_bank_receipts
                    ON customer_bank_receipts.id = sale_customer_bank_receipts.customer_bank_receipt_id
                WHERE customer_bank_receipts.status = 'POSTED'
                AND sale_customer_bank_receipts.sale_invoice_id = sales.id
            ), 0))
        SQL;

        // Correlated subquery to get credit_days for current customer’s chartOfAccount
        $creditDaysExpr = <<<SQL
            (SELECT chart_of_accounts.credit_days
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

            ->havingRaw('COALESCE(total_unpaid_amount, 0) > 0')
            ->get();

        return $customers;
    }

}
