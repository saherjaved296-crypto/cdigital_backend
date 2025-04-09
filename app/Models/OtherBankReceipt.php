<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtherBankReceipt extends Model
{
    use softDeletes;
    protected $guarded=[];

    //

    public function company()
    {
        return $this->belongsTo(Company::class,'company_id','id');
    }
    public function bankAccount(){
        return $this->belongsTo(ChartOfAccount::class,'bank_account_id','id');
    }
    public function otherBankReceiptItems()
    {
        return $this->hasMany(OtherBankReceiptItem::class,'other_bank_receipt_id','id');
    }
}
