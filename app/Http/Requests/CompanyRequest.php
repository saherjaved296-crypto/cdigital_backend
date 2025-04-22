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
            'legal_name' => 'required|string',
            'code' => 'nullable|string',
            'phone' => 'required|string',
            'email' => 'required|string',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'logo' => 'nullable|image',
        ];
    }
}
