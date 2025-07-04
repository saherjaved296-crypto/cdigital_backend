<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GLReportsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'type'=>'required',
            'from_date'=>'nullable',
            'to_date'=>'nullable',
            'gl_id'=>'required|numeric',
        ];
    }
}
