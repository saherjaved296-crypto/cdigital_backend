<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
            'legal_name' => 'nullable|string',
            'code' => 'nullable|string',
            'phone' => 'required|string',
            'fix' => 'nullable|string',
            'description' => 'nullable|string',
            'logo' => 'nullable|image',
        ];
    }
}
