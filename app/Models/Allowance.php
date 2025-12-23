<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Allowance extends Model
{
    use CompanyFilterTrait,softDeletes;

    protected $guarded = [];

    protected $casts = [
        'exclude_from_income_tax' => 'boolean',
        'is_editable' => 'boolean',
        'age_limit' => 'float',
        'percentage' => 'float',
        'fixed' => 'float',
        'total_amount' => 'float',
        'max_amount' => 'float',
        'min_amount' => 'float',
        'salary_limit' => 'float',
        'salary_limit' => 'float',
        'salary_limit' => 'float',
    ];

    public function frequancy()
    {
        return $this->belongsTo(Type::class, 'frequancy_id', 'id')->whereNotNull('parent_id');
    }

    public function employeeAllowances()
    {
        return $this->hasMany(EmployeeAllowance::class, 'allowance_id', 'id');
    }
}
