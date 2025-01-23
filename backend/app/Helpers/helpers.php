
<?php

use App\Models\Type;
if (!function_exists('format_date')) {
    function format_date($date, $format = 'd-m-Y')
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
