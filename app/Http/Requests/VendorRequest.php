<?php

namespace App\Http\Requests;

use App\Helpers\ResponseHelper;
use Illuminate\Validation\Rule;
use Doctrine\Inflector\Rules\English\Rules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class VendorRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('vendor');
        return [
            'name' => ['required','string'],
            'chart_of_account_id'=>['nullable'],
            'email' => ['nullable','email',Rule::unique('customer_and_vendors')->ignore($id)],
            'phone_number' => ['required'],
            'ntn_number' => ['nullable'],
            'address'=>['nullable'],
            'country_id'=>['required'],
            'city_id'=>['required'],
            'contact_persons' => ['required', 'array'],
            'contact_persons.*.name' => ['required', 'string'],
            'contact_persons.*.email' => ['required', 'email'],
            'contact_persons.*.phone_number' => ['required'],
            'contact_persons.*.designation' => ['required', 'string'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The field is required.',
            'name.string' => 'The Name must be a valid text.',
            
            'email.email' => 'Please enter a valid email.',
            
            'phone_number.required' => 'The phone number is required.',
            
            'address.required' => 'The address is required.',
            
            'country_id.required' => 'Please select a country.',
            'city_id.required' => 'Please select a city.',

            'contact_persons.required' => 'At least one contact person is required.',
            'contact_persons.array' => 'Contact persons must be provided as an array.',
            
            'contact_persons.*.name.required' => 'The field is required.',
            'contact_persons.*.name.string' => 'The name must be a valid text.',
            
            'contact_persons.*.email.required' => 'The field is required.',
            'contact_persons.*.email.email' => 'The email must have a valid email address.',
            
            'contact_persons.*.phone_number.required' => 'The field is required.',
            
            'contact_persons.*.designation.required' => 'The field is required.',
            'contact_persons.*.designation.string' => 'Designation must be a valid text.',
        ];
    }
    public function attributes()
    {
        return [
            'name' => 'vendor name',
            'phone_number' => 'vendor phone',
            'country_id' => 'country',
            'city_id' => 'city',
            'contact_persons.*.name' => 'contact person name',
            'contact_persons.*.email' => 'contact person email',
            'contact_persons.*.phone_number' => 'contact person phone',
            'contact_persons.*.designation' => 'contact person designation',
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
