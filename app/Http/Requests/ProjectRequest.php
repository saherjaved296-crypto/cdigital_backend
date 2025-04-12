<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['required'],
            'code' => ['required'],
            'budget'=> ['required'],
            'po_no'=> ['required'],
            'po_date'=> ['required'],
            'completion_date'=> ['required'],
        ];
    }
}
