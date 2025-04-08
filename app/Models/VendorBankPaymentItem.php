<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorBankPaymentItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function purchaseVoucher(){
        return $this->belongsTo(PurchaseVoucher::class,'purchase_voucher_id','id');
    }
}
