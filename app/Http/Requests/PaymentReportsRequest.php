<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentReportsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'type'=>'required',
            'from_date'=>'nullable',
            'from_date'=>'nullable',
            'bank_account_id'=>'required|numeric',
        ];
    }
}
