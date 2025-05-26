<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaxRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            "name" => "required|string",
            "type" => "required",
            "percentage" => "nullable",
            "fixed_amount" => "nullable",
            // "from_date" => "required",
            // "to_date" => "required",
            "description"=>"nullable",
        ];
    }
}
