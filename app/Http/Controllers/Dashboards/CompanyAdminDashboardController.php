<?php

namespace App\Http\Controllers\Dashboards;

use App\Http\Controllers\Controller;
use App\Models\ChartOfAccount;
use App\Models\CustomerAndVendor;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequisition;
use App\Models\Sale;
use App\Models\TotalSaleTax;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\VbpvTax;
use App\Models\VendorBankPayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CompanyAdminDashboardController extends Controller
{
    public function widgetsData()
    {

        return response()->json([
            'pendingPRs' => PurchaseRequisition::whereStatus('PENDING')->count(),
            'pendingPOs' => PurchaseOrder::whereStatus('PENDING')->count(),
            'pendingVendorBankPaymentAmount' => VendorBankPayment::whereStatus('PENDING')->sum('total_amount'),

            'pettyCashBalance' => $this->getPettyCashBalance(),
            'pendingTaxPayments' => $this->getPendingVendorTaxPaymmments(),
            'pendingVendorPayments' => $this->getPendingVendorPayments(),
            'overDueCustomerReceipts' => $this->getOverdueCustomerReceipts(),
        ]);
    }

    private function getPendingVendorTaxPaymmments()
    {
        return TotalSaleTax::whereIsPaid(0)->sum('amount') + VbpvTax::whereIsPaid(0)->sum('amount');
    }

    private function getPettyCashBalance()
    {
        $pettyCashAccountIds = ChartOfAccount::where('name', 'LIKE', '%petty%')->pluck('id')->toArray();

        return $this->getDebitMinusCredit($pettyCashAccountIds);
    }

    private function getPendingVendorPayments()
    {
        $accountIds = ChartOfAccount::where('name', 'LIKE', '%Trade Creditor%')->pluck('id')->toArray();

        return $this->getDebitMinusCredit($accountIds);
    }

    private function getDebitMinusCredit(array $accountIds)
    {
        $sumOfCredits = TransactionDetail::where(function ($query) use ($accountIds) {
            $query->whereIn('chart_of_account_id', $accountIds);
            $query->where('type', 'CREDIT');
        })->sum('amount');
        $sumOfDebits = TransactionDetail::where(function ($query) use ($accountIds) {
            $query->whereIn('chart_of_account_id', $accountIds);
            $query->where('type', 'DEBIT');
        })->sum('amount');

        return $sumOfDebits - $sumOfCredits;
    }

    private function getOverdueCustomerReceipts()
    {
        $unPaidSales = Sale::with('saleChartOfAccount')->whereColumn('total_amount', '>', 'paid_amount')->get();

        $overdueAmount = $unPaidSales->map(function ($sale) {
            $saleDate = \Carbon\Carbon::parse($sale->date);
            $currentDate = now();

            $daysDiff = $saleDate->diffInDays($currentDate);
            // Log::info("Sale id :".$sale->id." days difference :". $daysDiff. " credit days :".$sale->saleChartOfAccount->credit_days. " amount due : ".$sale->total_amount - $sale->paid_amount);
            if ($daysDiff > $sale->saleChartOfAccount->credit_days) {
                return $sale->total_amount - $sale->paid_amount;
            }

            return 0;
        })->sum();

        return $overdueAmount;
    }

    // -------------------- Sales vs Purchase Chart Data ----------------------
    public function salesVsPurchasesChartData($filter = 'quarter')
    {
        // Get Chart of Account IDs for Sales (Income) and Purchases (Expense)
        $saleAccountIds = ChartOfAccount::where('account_nature', 'INCOME')->pluck('id')->toArray();
        $purchaseAccountIds = ChartOfAccount::where('account_nature', 'EXPENSE')->pluck('id')->toArray();

        // Base queries
        $saleTransactions = TransactionDetail::whereIn('chart_of_account_id', $saleAccountIds);
        $purchaseTransactions = TransactionDetail::whereIn('chart_of_account_id', $purchaseAccountIds);

        // Prepare variables
        $labels = [];
        $salesSeries = [];
        $purchasesSeries = [];

        switch ($filter) {
            case 'month':
                // Group by month (current year only)
                $saleData = $saleTransactions
                    ->whereYear('created_at', now()->year)
                    ->selectRaw('MONTH(created_at) as period, SUM(amount) as total')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                $purchaseData = $purchaseTransactions
                    ->whereYear('created_at', now()->year)
                    ->selectRaw('MONTH(created_at) as period, SUM(amount) as total')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                // Month labels
                $labels = [
                    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                    5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug',
                    9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec',
                ];

                // Match data to months
                foreach (range(1, 12) as $month) {
                    $salesSeries[] = $saleData->firstWhere('period', $month)->total ?? 0;
                    $purchasesSeries[] = $purchaseData->firstWhere('period', $month)->total ?? 0;
                }
                break;

            case 'quarter':
                // Group by quarter (current year)
                $saleData = $saleTransactions
                    ->whereYear('created_at', now()->year)
                    ->selectRaw('QUARTER(created_at) as period, SUM(amount) as total')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                $purchaseData = $purchaseTransactions
                    ->whereYear('created_at', now()->year)
                    ->selectRaw('QUARTER(created_at) as period, SUM(amount) as total')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                // Quarter labels
                $labels = [
                    1 => 'Q1 (Jan–Mar)',
                    2 => 'Q2 (Apr–Jun)',
                    3 => 'Q3 (Jul–Sep)',
                    4 => 'Q4 (Oct–Dec)',
                ];

                foreach (range(1, 4) as $quarter) {
                    $salesSeries[] = $saleData->firstWhere('period', $quarter)->total ?? 0;
                    $purchasesSeries[] = $purchaseData->firstWhere('period', $quarter)->total ?? 0;
                }
                break;

            case 'year':
            default:
                // Group by year
                $saleData = $saleTransactions
                    ->selectRaw('YEAR(created_at) as period, SUM(amount) as total')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                $purchaseData = $purchaseTransactions
                    ->selectRaw('YEAR(created_at) as period, SUM(amount) as total')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                // Combine years from both datasets
                $labels = $saleData->pluck('period')->merge($purchaseData->pluck('period'))->unique()->sort()->values()->all();

                foreach ($labels as $year) {
                    $salesSeries[] = $saleData->firstWhere('period', $year)->total ?? 0;
                    $purchasesSeries[] = $purchaseData->firstWhere('period', $year)->total ?? 0;
                }
                break;
        }

        // Final chart data structure
        return [
            'labels' => array_values($labels),
            'sales' => $salesSeries,
            'purchases' => $purchasesSeries,
        ];
    }

    // ------------------------- Cash Flow Trend Chart Data ------------------
    public function cashFlowTrendChartData($filter = 'month')
    {
        // 1️⃣ Get Cash / Bank Accounts
        $cashAccountIds = ChartOfAccount::where('account_type', 'BANK_ACCOUNT')
            ->pluck('id')
            ->toArray();

        // 2️⃣ Base query for cash-related transactions
        $transactions = TransactionDetail::whereIn('chart_of_account_id', $cashAccountIds);

        // 3️⃣ Variables to hold grouped data
        $labels = [];
        $inflowSeries = [];
        $outflowSeries = [];
        $netFlowSeries = [];

        switch ($filter) {

            // ================================================
            // WEEKLY DATA (current month)
            // ================================================
            case 'week':
                $data = $transactions
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->selectRaw("
                        WEEK(created_at) as period,
                        SUM(CASE WHEN type = 'DEBIT' THEN amount ELSE 0 END) as inflow,
                        SUM(CASE WHEN type = 'CREDIT' THEN amount ELSE 0 END) as outflow,
                        SUM(
                            CASE WHEN type = 'DEBIT' THEN amount ELSE 0 END -
                            CASE WHEN type = 'CREDIT' THEN amount ELSE 0 END
                        ) as net
                    ")
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                $weeksInMonth = collect(range(1, now()->weeksInMonth));
                $labels = $weeksInMonth->map(fn ($week) => "Week $week")->toArray();

                foreach ($weeksInMonth as $week) {
                    $record = $data->firstWhere('period', $week);
                    $inflowSeries[] = $record->inflow ?? 0;
                    $outflowSeries[] = $record->outflow ?? 0;
                    $netFlowSeries[] = $record->net ?? 0;
                }
                break;

                // ================================================
                // MONTHLY DATA (current year)
                // ================================================
            case 'month':
                $data = $transactions
                    ->whereYear('created_at', now()->year)
                    ->selectRaw("
                        MONTH(created_at) as period,
                        SUM(CASE WHEN type = 'DEBIT' THEN amount ELSE 0 END) as inflow,
                        SUM(CASE WHEN type = 'CREDIT' THEN amount ELSE 0 END) as outflow,
                        SUM(
                            CASE WHEN type = 'DEBIT' THEN amount ELSE 0 END -
                            CASE WHEN type = 'CREDIT' THEN amount ELSE 0 END
                        ) as net
                    ")
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

                foreach (range(1, 12) as $month) {
                    $record = $data->firstWhere('period', $month);
                    $inflowSeries[] = $record->inflow ?? 0;
                    $outflowSeries[] = $record->outflow ?? 0;
                    $netFlowSeries[] = $record->net ?? 0;
                }
                break;

                // ================================================
                // YEARLY DATA (all years)
                // ================================================
            case 'year':
            default:
                $data = $transactions
                    ->selectRaw("
                        YEAR(created_at) as period,
                        SUM(CASE WHEN type = 'DEBIT' THEN amount ELSE 0 END) as inflow,
                        SUM(CASE WHEN type = 'CREDIT' THEN amount ELSE 0 END) as outflow,
                        SUM(
                            CASE WHEN type = 'DEBIT' THEN amount ELSE 0 END -
                            CASE WHEN type = 'CREDIT' THEN amount ELSE 0 END
                        ) as net
                    ")
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                $labels = $data->pluck('period')->toArray();

                foreach ($labels as $year) {
                    $record = $data->firstWhere('period', $year);
                    $inflowSeries[] = $record->inflow ?? 0;
                    $outflowSeries[] = $record->outflow ?? 0;
                    $netFlowSeries[] = $record->net ?? 0;
                }
                break;
        }

        // 4️⃣ Return formatted chart data
        return [
            'labels' => $labels,
            'inFlowDataset' => $inflowSeries,
            'outFlowDataset' => $outflowSeries,
            'net' => $netFlowSeries,
        ];
    }

    public function vendorAgingAnalysisChartData()
    {
        $today = Carbon::now();
        $filters = collect([]);

        $unpaidExpr = <<<'SQL'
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
        $creditDaysExpr = <<<'SQL'
            (SELECT chart_of_accounts.credit_days
            FROM chart_of_accounts
            WHERE chart_of_accounts.id = customer_and_vendors.chart_of_account_id)
        SQL;

        // Correlated subquery to get credit_limit for current customer’s chartOfAccount
        $creditLimitExpr = <<<'SQL'
            (SELECT chart_of_accounts.credit_limit
            FROM chart_of_accounts
            WHERE chart_of_accounts.id = customer_and_vendors.chart_of_account_id)
        SQL;

        $customers = CustomerAndVendor::companyFilter()
            ->with(['chartOfAccount:id,credit_limit,credit_days'])
            ->where('type', 'CUSTOMER')

            ->withSum(['sales as total_sales_amount' => function ($query) {
                $query->where('status', 'POSTED');
                // ->filterByDate($filters, 'date');
            }], 'total_amount')

            // Total unpaid (pending or partially paid, and overdue beyond credit_days)
            ->withSum(['sales as total_unpaid_amount' => function ($query) use ($unpaidExpr, $today, $creditDaysExpr) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    // ->filterByDate($filters, 'date')
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr");
            }], DB::raw($unpaidExpr))

            // Aging current (0 days overdue but beyond credit_days)
            ->withSum(['sales as range_current' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    // ->filterByDate($filters, 'date')
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr")
                    ->where(DB::raw("DATEDIFF('$today', sales.date)"), 0);
            }], DB::raw($unpaidExpr))

            // Aging 1–30 days overdue
            ->withSum(['sales as range_1_30' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    // ->filterByDate($filters, 'date')
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr")
                    ->whereBetween(DB::raw("DATEDIFF('$today', sales.date)"), [1, 30]);
            }], DB::raw($unpaidExpr))

            // Aging 31–45 days overdue
            ->withSum(['sales as range_31_45' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    // ->filterByDate($filters, 'date')
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr")
                    ->whereBetween(DB::raw("DATEDIFF('$today', sales.date)"), [31, 45]);
            }], DB::raw($unpaidExpr))

            // Aging 46–60 days overdue
            ->withSum(['sales as range_46_60' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    // ->filterByDate($filters, 'date')
                    ->whereRaw("DATEDIFF('$today', sales.date) > $creditDaysExpr")
                    ->whereBetween(DB::raw("DATEDIFF('$today', sales.date)"), [46, 60]);
            }], DB::raw($unpaidExpr))

            // Aging over 60 days overdue
            ->withSum(['sales as range_over' => function ($query) use ($today, $unpaidExpr, $creditDaysExpr) {
                $query->where('status', 'POSTED')
                    ->whereRaw("$unpaidExpr > 0")
                    // ->filterByDate($filters, 'date')
                    ->whereRaw("DATEDIFF('$today', sales.date) >= $creditDaysExpr")
                    ->where(DB::raw("DATEDIFF('$today', sales.date)"), '>', 60);
            }], DB::raw($unpaidExpr))

            // Append Total Credit Note Amount with Sale
            ->withSum(['sales as total_credit_note_amount' => function ($query) {
                $query->where('sales.status', 'POSTED')
                    // ->filterByDate($filters, 'date')
                    ->join('customer_credit_notes', 'customer_credit_notes.sale_id', '=', 'sales.id')
                    ->where('customer_credit_notes.status', 'POSTED');
            }], 'customer_credit_notes.total_amount')

            // Check if Total unpaid Amount > Credit Limit defind in Chart of account
            ->havingRaw("COALESCE(total_unpaid_amount, 0) > $creditLimitExpr")

            // Moreover, Total Unpaid amount is > zero
            ->havingRaw('COALESCE(total_unpaid_amount, 0) > 0')
            ->orderBy('name')
            ->get();

        return [
            'total_sales_amount' => $customers->sum('total_sales_amount'),
            'total_unpaid_amount' => $customers->sum('total_unpaid_amount'),
            'range_current' => $customers->sum('range_current'),
            'range_1_30' => $customers->sum('range_1_30'),
            'range_31_45' => $customers->sum('range_31_45'),
            'range_46_60' => $customers->sum('range_46_60'),
            'range_over' => $customers->sum('range_over'),
            'credit_note_amount' => $customers->sum('total_credit_note_amount'),
        ];
    }

    public function transactionStateChartData($filter = 'month')
    {
        $labels = [];
        $transactionCountSeries = [];

        $query = Transaction::query();

        switch ($filter) {

            // -------------------------------------------------
            // TODAY (hourly: 0–23)
            // -------------------------------------------------
            case 'today':

                $data = $query
                    ->whereDate('created_at', today())
                    ->selectRaw('HOUR(created_at) as period, COUNT(*) as transaction_count')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                // 24 hours
                $labels = collect(range(0, 23))
                    ->map(fn ($h) => sprintf('%02d:00', $h))
                    ->toArray();

                foreach (range(0, 23) as $hour) {
                    $record = $data->firstWhere('period', $hour);
                    $transactionCountSeries[] = $record->transaction_count ?? 0;
                }

                break;

                // -------------------------------------------------
                // WEEKLY (Current Month)
                // -------------------------------------------------
            case 'week':

                $data = $query
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->selectRaw('WEEK(created_at) as period, COUNT(*) as transaction_count')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                $weeks = collect(range(1, now()->weeksInMonth));
                $labels = $weeks->map(fn ($week) => "Week $week")->toArray();

                foreach ($weeks as $week) {
                    $record = $data->firstWhere('period', $week);
                    $transactionCountSeries[] = $record->transaction_count ?? 0;
                }

                break;

                // -------------------------------------------------
                // MONTHLY (Current Year)
                // -------------------------------------------------
            case 'month':

                $data = $query
                    ->whereYear('created_at', now()->year)
                    ->selectRaw('MONTH(created_at) as period, COUNT(*) as transaction_count')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                    'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

                foreach (range(1, 12) as $month) {
                    $record = $data->firstWhere('period', $month);
                    $transactionCountSeries[] = $record->transaction_count ?? 0;
                }

                break;

                // -------------------------------------------------
                // YEARLY (All Years)
                // -------------------------------------------------
            case 'year':
            default:

                $data = $query
                    ->selectRaw('YEAR(created_at) as period, COUNT(*) as transaction_count')
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

                $labels = $data->pluck('period')->toArray();

                foreach ($labels as $year) {
                    $record = $data->firstWhere('period', $year);
                    $transactionCountSeries[] = $record->transaction_count ?? 0;
                }

                break;
        }

        return [
            'labels' => $labels,
            'transactionCount' => $transactionCountSeries,
        ];
    }
}
