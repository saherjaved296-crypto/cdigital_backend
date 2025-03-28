<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankPayment extends Model
{
    use softDeletes;
    protected $guarded=[];
    public function bank_payment_items(){
        return $this->hasMany(BankPaymetItem::class);
    }

    //
}
