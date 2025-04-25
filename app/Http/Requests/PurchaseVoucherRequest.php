<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;


class PurchaseVoucherRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'purchase_requisition_id' => 'required|integer',
            'date' => 'required|date',
            'bill_invoice_date' => 'required|date',
            'bill_invoice_number' => 'required',
            'total_amount' => 'required|integer',
            'description' => 'required|string|max:500',
            'created_by_id' => 'nullable|integer',
            'updated_by_id' => 'nullable|integer',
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
