<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtherBankReceiptItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    //
    public function otherBankReceipt()
    {
        return $this->belongsTo(OtherBankReceipt::class,'other_bank_receipt_id','id');
    }
    public function account()
    {
        return $this->belongsTo(ChartOfAccount::class,'chart_of_account_id','id');
    }
}
