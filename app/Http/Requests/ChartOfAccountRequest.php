<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class ChartOfAccountRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $companyId = Auth::user()->company_id; // Get company_id from the logged-in user

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('chart_of_accounts')->where(function ($query) use ($companyId) {
                    return $query->where('company_id', $companyId); // Ensure name is unique per company
                }),
            ],
            'level' => 'required|integer|min:1',
            'parent_id' => 'nullable|integer|exists:chart_of_accounts,id',
            'type' => 'required|in:GROUP,DETAIL',
            'account_nature' => 'required|in:ASSETS,LIABILITIES,EQUITY,INCOME,EXPENSE,NONE',
            'account_type' => 'nullable|in:RECEIVABLE_ACCOUNT,PAYABLE_ACCOUNT,BANK_ACCOUNT,NORMAL_ACCOUNT',
            'account_category_id' => 'nullable|integer|exists:types,id',
            'open_item' => 'required|boolean',
            'active' => 'required|boolean',
            'allow_negative_balance' => 'required|boolean',
            'credit_days' => 'required|integer|min:0',
        ];
    }
}
