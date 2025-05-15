<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class OtherBankPaymentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'purchase_requisition_id' => 'required|integer',
            'bank_account_id' => 'required|integer',
            'date' => 'required|date|date_format:Y-m-d',
            'cheque_number' => 'required',
            'amount' => 'required|numeric',
            'description' => 'required|string|max:500',
            'other_accounts' => 'required|array',
            'other_accounts.*.account_id' => 'required|integer',
            'other_accounts.*.amount' => 'required|numeric',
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
