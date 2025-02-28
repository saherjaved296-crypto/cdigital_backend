<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'nullable',
            'unit_id' => 'nullable',
            'category_id' => 'nullable|integer',
            'sub_category_id' => 'nullable|integer',
            'status' => 'nullable',
            'description' => 'nullable|string|max:500',
            'created_by_id' => 'nullable|integer',
            'updated_by_id' => 'nullable|integer',
        ];
    }
}
