<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankReconcilitionPayment extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function bank_reconcilation(){
        $this->belongsTo(BankReconcilition::class);
    }
}
