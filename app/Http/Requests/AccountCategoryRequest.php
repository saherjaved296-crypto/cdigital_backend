<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccountCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
            return [
                'chart_of_account_id'=>'required',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:500',
            ];
    }
}
