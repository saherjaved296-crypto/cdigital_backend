<?php

namespace App\Models;

use App\Traits\Approver;
use App\Traits\CompanyFilterTrait;
use App\Traits\Creator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payroll extends Model
{
    use Approver, CompanyFilterTrait, Creator, softDeletes;

    protected $guarded = [];

    protected $with = ['creator', 'approver'];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Type::class, 'department_id', 'id');
    }

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }

    public function payrollItems()
    {
        return $this->hasMany(PayrollItem::class, 'payroll_id', 'id');
    }

    public function journalVoucher()
    {
        return $this->belongsTo(JournalVoucher::class);
    }
}
