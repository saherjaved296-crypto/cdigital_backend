<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerBankReceiptTax extends Model
{
    use softDeletes;
    protected $guarded=[];

    //

    public function customerBankReceipt()
    {
        return $this->belongsTo(CustomerBankReceipt::class,'customer_bank_receipt_id','id');
    }
    public function taxAccount()
    {
        return $this->belongsTo(AccountCategory::class,'tax_account_id','id');
    }
}
