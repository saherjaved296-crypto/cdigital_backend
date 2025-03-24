<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VendorRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['required','string'],
            'email' => ['nullable','email'],
            'telephone_no' => ['required','digits:11'],
            'ntn_no' => ['nullable','integer','digits:13'],
            'address'=>['required'],
            'contact_person'=>['required','integer','digits:11'],
            'fax'=>['nullable'],
            'country_id'=>['required'],
            'city_id'=>['required'],
        ];
    }
    public function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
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
