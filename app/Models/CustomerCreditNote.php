<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerCreditNote extends Model
{
    use softDeletes;
    protected $guarded=[];

    //

    public function customer()
    {
        return $this->belongsTo(CustomerAndVendor::class,'customer_id','id');
    }
    public function sale()
    {
        return $this->belongsTo(Sale::class,'sale_id','id');
    }
    public function customerCreditNoteItems()
    {
        return $this->hasMany(CustomerCreditNoteItem::class,'customer_credit_note_id','id');
    }
    public function approvedBy()
    {
        return $this->belongsTo(User::class,'approved_by_id','id');
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class,'created_by_id','id');
    }
    public function updatedBy()
    {
        return $this->belongsTo(User::class,'updated_by_id','id');
    }
    public function company()
    {
        return $this->belongsTo(Company::class,'company_id','id');
    }
}
