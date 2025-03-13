<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use App\Helpers\ResponseHelper;
class CustomerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('customer');
        return [
            'name' => ['required','string'],
            // 'email' => ['required','unique:customer_and_vendors,email'],
            'email' => [
                'required',
                'email',
                $id ? 'unique:customer_and_vendors,email,' . $id : 'unique:customer_and_vendors,email',
            ],
            'telephone_no' => ['required','integer','digits:11'],
            'ntn_no' => ['required','integer','digits:13'],
            'management_notes'=>['required'],
            'address'=>['required'],
            'contact_person'=>['required','integer','digits:11'],
            'designation'=>['required','string'],
            'fax'=>['required'],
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
