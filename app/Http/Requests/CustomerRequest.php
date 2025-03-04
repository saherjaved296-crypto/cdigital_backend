<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['required'],
            'email' => ['required','email'],
            'telephone_no' => ['required'],
            'ntn_no' => ['required'],
            'management_notes'=>['required'],
            'address'=>['required'],
            'contact_person'=>['required'],
            'designation'=>['required'],
            'fax'=>['required'],
        ];
    }
}
