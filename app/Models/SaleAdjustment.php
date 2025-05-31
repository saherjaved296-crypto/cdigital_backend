<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleAdjustment extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function customerBankReceipt(){
        return $this->belongsTo(CustomerBankReceipt::class,'customer_bank_receipt_id','id');
    }
}
