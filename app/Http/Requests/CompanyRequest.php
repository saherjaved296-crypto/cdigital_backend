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
            'code' => 'required|string',
            'description' => 'required|string',
            'status' => 'required|string',
            'address' => 'required|string',
            'logo' => 'nullable|image',
        ];
    }
}
