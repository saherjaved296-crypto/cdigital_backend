<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerVendorTaxType extends Model
{
    use softDeletes;
    protected $guarded=[];
    public function tax_type(){
        return $this->belongsTo(CustomerAndVendor::class,'tax_type_id','id');
    }
}
