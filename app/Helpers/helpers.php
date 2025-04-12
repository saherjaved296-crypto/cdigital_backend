
<?php

use App\Models\Type;
use Haruncpi\LaravelIdGenerator\IdGenerator;
if (!function_exists('format_date')) {
    function format_date($date, $format = 'd-m-Y')
    {
        return \Carbon\Carbon::parse($date)->format($format);
    }
}

if (!function_exists('formatDateYmd')) {
    function formatDateYmd($date, $format = 'Y-m-d')
    {
        return \Carbon\Carbon::parse($date)->format($format);
    }
}


if (!function_exists('getChildTypes')) {
    function getChildTypes($group)
    {
        return Type::whereHas('parent', function ($query) use ($group) {
            $query->where('name', 'LIKE', $group);
        })->orderBy('order')->get();
    }
}

if(!function_exists('generateRandomNo')){
    // Generate random number for order tracking
    function generateRandomNo($table,$column,$length,$prefix=null){
        return IdGenerator::generate([
            'table' => $table,
            'field' => $column,
            'prefix' => $prefix ?? '1',
            'length'=>$length
        ]);
    }
}


if(!function_exists('generateVoucherCode')){
    // Generate random number for order tracking
    function generateVoucherCode($table,$column,$length,$prefix=null,$year=Null){
        return IdGenerator::generate([
            'table' => $table,
            'field' => $column,
            'prefix' => $prefix.$year.'-' ?? '1-'.$year,
            'length'=>$length,
            'reset_on_prefix_change' => true, // only works in newer versions
        ]);
    }
}