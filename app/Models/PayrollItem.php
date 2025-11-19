<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayrollItem extends Model
{
    use softDeletes;

    protected $guarded = [];

    protected $fillable = [
        'payroll_id',
        'employee_id',
        'basic_pay',
        'imprest',
        'advance',
        'tax',
        'other',
        'overtime',
        'leave_without_pay_days',
        'leave_without_pay_amount',
        'allowances',
        'allowances_other',
        'allowances_json',
        'deductions',
        'deductions_json',
        'contributions',
        'gross_salary',
        'net_salary',
        'net_pay',
        'created_by_id',
        'updated_by_id',
    ];

    protected $casts = [
        'allowances_json' => 'array',
        'deductions_json' => 'array',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }
}
