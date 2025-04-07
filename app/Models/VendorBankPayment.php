<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorBankPayment extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function vendorBankPaymentItems(){
        return $this->hasMany(VendorBankPaymentItem::class);
    }

    public function chartOfAccount(){
        return $this->belongsTo(ChartOfAccount::class,'vendor_account_id','id');
    }
}
