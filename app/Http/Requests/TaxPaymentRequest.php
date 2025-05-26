<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class TaxPaymentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'bank_account_id' => 'required|integer',
            'date' => 'required|date|date_format:Y-m-d',
            'cheque_number' => 'required',
            'amount' => 'required|numeric',
            'description' => 'required|string|max:500',
            'payment_vouchers' => 'required|array',
            'payment_vouchers.*.vendor_bank_payment_id' => 'required|integer',
            'payment_vouchers.*.voucher_taxes' => 'required|array',
            'payment_vouchers.*.voucher_taxes.*.tax_id' => 'required|integer',
            'payment_vouchers.*.voucher_taxes.*.amount' => 'required|numeric',
            'payment_vouchers.*.voucher_taxes.*.vbpv_tax_id' => 'required|integer',
            'payment_vouchers.*.voucher_taxes.*.is_selected' => 'required|boolean',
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
