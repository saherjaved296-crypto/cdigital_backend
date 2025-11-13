<?php

namespace App\Models;

use App\Traits\Approver;
use App\Traits\Creator;
use App\Traits\Updator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CompanyFilterTrait;
use App\Traits\HasStatusFilter;


class CustomerCreditNote extends Model
{
    use softDeletes,CompanyFilterTrait,Creator,Updator,Approver, HasStatusFilter;

    protected $guarded=[];
    protected $with = ['creator','approver'];

    public function transaction(){
        return $this->morphOne(Transaction::class,'transactionable');
    }
    public function customer()
    {
        return $this->belongsTo(CustomerAndVendor::class,'customer_id','id');
    }
    public function sale()
    {
        return $this->belongsTo(Sale::class,'sale_id','id');
    }
    public function company()
    {
        return $this->belongsTo(Company::class,'company_id','id');
    }

    public function saleChartOfAccount(){
        return $this->belongsTo(ChartOfAccount::class,'sale_account_id','id');
    }

    public function creditNoteTaxes()
    {
        return $this->hasMany(CustomerCreditNoteTax::class,'customer_credit_note_id','id');
    }
    public function attachment(){
        return $this->morphOne(Image::class,'imageable');
    }
    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }
    public function approvedBy()
    {
        return $this->belongsTo(User::class,'approved_by_id','id');
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class,'created_by_id','id');
    }
}
