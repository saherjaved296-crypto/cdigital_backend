<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BankReconciliationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // Define your validation rules here
        ];
    }
}
