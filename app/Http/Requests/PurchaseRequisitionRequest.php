<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequisitionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'requisition_date' => 'nullable|date',
            'type_id' => 'nullable|integer',
            'project_id' => 'nullable|integer',
            'site_id' => 'nullable|integer',
            'expense_amount' => 'nullable|integer',
            'created_by_id' => 'nullable|integer',
            'updated_by_id' => 'nullable|integer',
        ];
    }
}
