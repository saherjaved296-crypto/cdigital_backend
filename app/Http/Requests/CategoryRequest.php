<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable',
            'status' => 'required',
            'description' => 'nullable|string|max:500',
            // 'chart_of_account_id' => [
            //     Rule::requiredIf(function () {
            //         return !is_null($this->parent_id);
            //     }),
            //     'integer',
            //     Rule::unique('categories')
            //         ->where(fn ($query) => $query->whereNull('deleted_at')),
            // ],
        ];
    }
}
