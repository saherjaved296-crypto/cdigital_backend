<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JournalVoucher extends Model
{
    //
    use SoftDeletes;
    protected $guarded=[];

    public function company(){
        return $this->belongsTo(Company::class,'company_id','id');
    }

    public function journalVoucherItem(){
        return $this->hasMany(JournalVoucherItem::class,'journal_voucher_id','id');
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
}
