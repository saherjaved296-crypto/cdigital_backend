<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtherBankPaymentItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function bank_payment(){
        return $this->belongsTo(OtherBankPayment::class,'other_bank_payment_id','id');
    }
    public function account(){
        return $this->belongsTo(ChartOfAccount::class,'account_id','id')->where('type','DETAIL');
    }

    public function extensionable()
    {
        return $this->morphMany(Extensionable::class, 'extensionable');
    }

    public function voucher(){
        return $this->belongsTo(OtherBankPayment::class,'other_bank_payment_id','id');
    }
}
