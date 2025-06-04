<?php

namespace App\Models;

use App\Models\CustomerBankReceipt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerBankReceiptItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    //

    public function customerBankReceipt()
    {
        return $this->belongsTo(CustomerBankReceipt::class,'customer_bank_receipt_id','id');
    }

    public function chartOfAccount(){
        return $this->belongsTo(ChartOfAccount::class,'account_id','id');
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class,'sale_id','id');
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class,'created_by_id','id');
    }
    public function updatedBy()
    {
        return $this->belongsTo(User::class,'updated_by_id','id');
    }
}
