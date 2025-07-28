<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankCheque extends Model
{
    use softDeletes,CompanyFilterTrait;
    protected $guarded=[];

    //

    public function bankAccount()
    {
        return $this->belongsTo('App\Models\ChartOfAccount', 'bank_account_id');
    }
    public function chequable()
    {
        return $this->morphTo();
    }
}
