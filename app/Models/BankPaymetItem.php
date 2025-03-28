<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankPaymetItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function bank_payment(){
        return $this->belongsTo(BankPayment::class);
    }
}
