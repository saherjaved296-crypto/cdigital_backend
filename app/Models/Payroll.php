<?php

namespace App\Models;

use App\Traits\Approver;
use App\Traits\Creator;
use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payroll extends Model
{
    use softDeletes,CompanyFilterTrait,Creator,Approver;
    protected $guarded=[];
    protected $with = ['creator','approver'];

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }

    public function payrollItems()
    {
        return $this->hasMany(PayrollItem::class, 'payroll_id', 'id');
    }
}
