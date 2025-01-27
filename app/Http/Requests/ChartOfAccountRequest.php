<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class ChartOfAccountRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nature_id' => 'nullable|exists:types,id', 
            'name' => 'required|string|max:255',
            'code' => 'required',
            'type_id' => 'required|integer',
            'nature_id' => 'nullable|integer',
            'credit_days' => 'nullable|integer',
            'company_id' => 'nullable|integer',
        ];
    }
}
