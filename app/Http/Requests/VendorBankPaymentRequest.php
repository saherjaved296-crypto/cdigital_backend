<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class VendorBankPaymentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'date' => 'required|date',
            'cheque_number' => 'required|integer',
            'description' => 'required|string|max:500',
            'total_amount' => 'required|integer',
            'less_tax_amount' => 'required|integer',
            'cheque_amount' => 'required|integer',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->getMessages();
        $response = [
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $errors
        ];
        
        throw new ValidationException($validator, response()->json($response, 422));
    }
}
