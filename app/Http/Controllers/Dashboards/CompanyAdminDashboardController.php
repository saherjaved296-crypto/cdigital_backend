<?php

namespace App\Http\Controllers\Dashboards;

use App\Http\Controllers\Controller;
use App\Models\ChartOfAccount;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequisition;
use App\Models\Sale;
use App\Models\TotalSaleTax;
use App\Models\TransactionDetail;
use App\Models\VbpvTax;
use App\Models\VendorBankPayment;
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
}
