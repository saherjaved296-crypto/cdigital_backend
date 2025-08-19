<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankTransferVoucherItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    
    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'chart_of_account_id','id');
    }

    public function chequable(){
        return $this->morphOne(BankCheque::class, 'chequable');
    }

    public function bankTransferVoucher()
    {
        return $this->belongsTo(BankTransferVoucher::class, 'bank_transfer_voucher_id','id');
    }

    //
}
