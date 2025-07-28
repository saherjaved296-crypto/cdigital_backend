<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerVendorTaxType extends Model
{
    use softDeletes;
    protected $guarded=[];
    public function customervendor(){
        return $this->belongsTo(CustomerAndVendor::class,'customer_vendor_id','id');
    }
    public function tax_type(){
        return $this->belongsTo(Type::class,'tax_type_id','id');
    }
}
