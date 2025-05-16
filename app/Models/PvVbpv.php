<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PvVbpv extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function purchaseVoucher(){
        return $this->belongsTo(PurchaseVoucher::class,'purchase_voucher_id','id');
    }

    public function vendorBankPayment(){
        return $this->belongsTo(VendorBankPayment::class,'vendor_bank_payment_id','id');
    }
    public function pvVbpvTaxs(){
        return $this->hasMany(PvVbpvTax::class,'pv_vbpv_id','id');
    }
}
