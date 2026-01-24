<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;

abstract class Controller
{
    //
    public static function findSubstring($s, $k)
    {
        // return $k;
        $vowels = 'aeiou';
        $maxlength = 0;
        $current = '';
        $longest = '';

        for ($i = 0; $i < strlen($s); $i++) {
            if (strpos($vowels, $s[$i]) != false) {
                $current .= $s[$i];

                if (strlen($current) > $maxlength) {
                    $maxlength = strlen($current);
                    $longest = $current;
                }
            } else {
                $current = '';
            }
        }

        return $longest;

        // Write your code here

    }

    protected function respond(array $result, int $successCode = 200)
    {
        return $result['success']
            ? ResponseHelper::success($result['data'], $successCode, $result['message'])
            : ResponseHelper::error($result['message'], 422);
    }
}
