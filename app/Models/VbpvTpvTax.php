<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VbpvTpvTax extends Model
{
    use softDeletes;
    protected $guarded=[];

    //

    public function tax_payment(){
        return $this->belongsTo(TaxPayment::class,'tax_payment_id','id');
    }
    
    public function vendor_bank_payment(){
        return $this->belongsTo(VendorBankPayment::class,'vendor_bank_payment_id','id');
    }

    public function vbpv_tax(){
        return $this->belongsTo(VbpvTax::class,'vbpv_tax_id','id');
    }
    public function tax(){
        return $this->belongsTo(Tax::class,'tax_id','id');
    }
    
}
