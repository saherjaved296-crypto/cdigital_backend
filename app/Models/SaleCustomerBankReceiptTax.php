<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleCustomerBankReceiptTax extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function tax()
    {
        return $this->belongsTo(Tax::class,'tax_id','id');
    }
    public function saleTax(){
        return $this->belongsTo(SaleTax::class,'sale_tax_id','id');
    }
}
