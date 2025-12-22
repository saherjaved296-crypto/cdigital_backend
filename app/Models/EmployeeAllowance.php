<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeAllowance extends Model
{
    use softDeletes;

    protected $guarded = [];

    public function allowanceDetail()
    {
        return $this->belongsTo(Allowance::class, 'allowance_id', 'id')
            ->select([
                'id',
                'code',
                'name',
                'type',
                'fixed',
                'age_limit',
                'company_id',
                'max_amount',
                'min_amount',
                'percentage',
                'amount_type',
                'is_editable',
                'frequancy_id',
                'salary_limit',
                'total_amount',
                'amount_based_on',
                'exclude_from_income_tax',
            ]);
    }
}
