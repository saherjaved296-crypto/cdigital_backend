<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Allowance extends Model
{
    use softDeletes,CompanyFilterTrait;
    protected $guarded=[];

    //

    public function frequancy()
    {
        return $this->belongsTo(Type::class, 'frequancy_id','id')->whereNotNull('parent_id');
    }

    public function employeeAllowances()
    {
        return $this->hasMany(EmployeeAllowance::class, 'allowance_id', 'id');
    }
}
