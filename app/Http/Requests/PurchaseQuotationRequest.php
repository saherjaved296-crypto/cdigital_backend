<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseQuotationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'requisition_id' => 'required|integer',
            'vendor_id' => 'required|integer',
            'quotation_date' => 'nullable|date',
            'delivery_date' => 'nullable|date',
            'payment_terms' => 'nullable|string',
            'created_by_id' => 'nullable|integer',
            'updated_by_id' => 'nullable|integer',
        ];
    }
}
