<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use CompanyFilterTrait, softDeletes;

    protected $guarded = [];

    public function attachment()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function deficiencies()
    {
        return $this->hasMany(EmployeeDeficiency::class, 'employee_id', 'id');
    }

    public function illnesses()
    {
        return $this->hasMany(EmployeeSeriousIllness::class, 'employee_id', 'id');
    }

    public function employeeDetail()
    {
        return $this->hasOne(EmployeeDetail::class, 'employee_id', 'id');
    }

    public function employeeEducation()
    {
        return $this->hasMany(EmployeeEducation::class, 'employee_id', 'id');
    }

    public function referedBy()
    {
        return $this->belongsTo(Employee::class, 'refered_by_id', 'id');
    }

    public function maritalStatus()
    {
        return $this->belongsTo(Type::class, 'marital_status_id', 'id');
    }

    public function withLiving()
    {
        return $this->belongsTo(Type::class, 'with_living_id', 'id');
    }

    public function employeeAllowances()
    {
        return $this->hasMany(EmployeeAllowance::class, 'employee_id', 'id')
            ->whereHas('allowanceDetail', function ($q) {
                $q->where('type', 'ALLOWANCE');
            })->select('id', 'employee_id', 'allowance_id', 'allowance_amount');
    }

    public function employeeDeductions()
    {
        return $this->hasMany(EmployeeAllowance::class, 'employee_id', 'id')
            ->whereHas('allowanceDetail', function ($q) {
                $q->where('type', 'DEDUCTION');
            })->select('id', 'employee_id', 'allowance_id', 'allowance_amount');
    }
}
