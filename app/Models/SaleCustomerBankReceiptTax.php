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
}
