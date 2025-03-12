<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BankReconcilitionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            "bank" => "required",
            "balance" => "required|integer",
            "check_no" => "required|integer",
         ];
    }
}
