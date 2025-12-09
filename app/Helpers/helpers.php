
<?php

use App\Models\ChartOfAccount;
use App\Models\TransactionDetail;
use App\Models\Type;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

if (! function_exists('format_date')) {
    function format_date($date, $format = 'd-m-Y')
    {
        return \Carbon\Carbon::parse($date)->format($format);
    }
}

if (! function_exists('formatDateYmd')) {
    function formatDateYmd($date, $format = 'Y-m-d')
    {
        return \Carbon\Carbon::parse($date)->format($format);
    }
}

if (! function_exists('formatMonthYear')) {
    function formatMonthYear($monthYear, $format = 'Y-m-d')
    {
        return \Carbon\Carbon::createFromFormat('m-Y', $monthYear)->format($format);
    }
}

if (! function_exists('getChildTypes')) {
    function getChildTypes($group)
    {
        return Type::whereHas('parent', function ($query) use ($group) {
            $query->where('name', 'LIKE', $group);
        })->orderBy('order')->get();
    }
}

if (! function_exists('generateRandomNo')) {
    // Generate random number for order tracking
    function generateRandomNo($table, $column, $length, $prefix = null)
    {
        return IdGenerator::generate([
            'table' => $table,
            'field' => $column,
            'prefix' => $prefix ?? '1',
            'length' => $length,
        ]);
    }
}

if (! function_exists('generateVoucherCode')) {
    // Generate random number for order tracking
    function generateVoucherCode($table, $column, $length, $prefix = null, $year = null)
    {
        return IdGenerator::generate([
            'table' => $table,
            'field' => $column,
            'prefix' => $prefix.$year.'-' ?? '1-'.$year,
            'length' => $length,
            'reset_on_prefix_change' => true, // only works in newer versions
        ]);
    }
}

if (! function_exists('getAccountAmount')) {
    function getAccountAmount($chart_of_account_id)
    {
        $query = TransactionDetail::where('chart_of_account_id', $chart_of_account_id);
        // $data['petty_cash_account_id'] = $chart_of_account_id;
        $data['total_amount'] = (clone $query)->sum('amount');
        $data['credit_amount'] = (clone $query)->where('type', 'CREDIT')->sum('amount');
        $data['debit_amount'] = (clone $query)->where('type', 'DEBIT')->sum('amount');
        $data['balance'] = $data['debit_amount'] - $data['credit_amount'];

        return $data;
    }
}

if (! function_exists('getChartOfAccountName')) {
    function getChartOfAccountName($chart_of_account_id)
    {
        $chartOfAccount = ChartOfAccount::where('id', $chart_of_account_id)->first();
        if (! $chartOfAccount) {
            return null;
        }

        return $chartOfAccount;
    }
}

if (! function_exists('ItemhasAmount')) {
    function ItemhasAmount($item, $type)
    {
        $each_bank_has_amount = TransactionDetail::where('chart_of_account_id', $item->chart_of_account_id)
            ->where('type', $type)->sum('amount');
        if ($each_bank_has_amount < $item->amount) {
            return [
                'success' => false,
                'message' => 'Insufficient balance in this account.'.getChartOfAccountName($item->chart_of_account_id)->name,
            ];
        }

        return [
            'success' => true,
        ];
    }
}

if (! function_exists('generateCode')) {
    function generateCode($table, $prefix)
    {
        $lastCode = DB::table($table)->where('company_id', Auth::user()->company_id)->orderBy('number', 'desc')->first();

        $current_year = date('y');
        if (! $lastCode) {
            return [
                'code' => "$prefix-{$current_year}-0001",
                'number' => 1,
            ];
        }

        $nextNumber = $lastCode->number + 1;
        $leadingZeros = str_pad('', 4 - strlen($nextNumber), '0'); // Ensure 3 digits

        return [
            'code' => "$prefix-{$current_year}-{$leadingZeros}{$nextNumber}",
            'number' => $nextNumber,
        ];

    }
    //     function generateCode($table, $prefix)
    // {
    //     $currentYear = date('y');
    //     $lastCode = DB::table($table)
    //         ->where('company_id', Auth::user()->company_id)
    //         ->orderBy('number', 'desc')
    //         ->first();

    //     if (!$lastCode || substr($lastCode->code, -8, 2) != $currentYear) {
    //         return [
    //             'code' => "$prefix-{$currentYear}-0001",
    //             'number' => 1,
    //         ];
    //     }

    //     $nextNumber = $lastCode->number + 1;
    //     $formattedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT); // Ensure 4 digits (0001)

    //     return [
    //         'code' => "$prefix-{$currentYear}-{$formattedNumber}",
    //         'number' => $nextNumber,
    //     ];
    // }
}

if (! function_exists('getLastDateOfPeriod')) {
    function getLastDateOfPeriod($period)
    {
        [$month, $year] = explode('-', $period);

        return date('Y-m-t', strtotime("$year-$month-01"));
    }
}
