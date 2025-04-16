<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PettyCashItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    //
   public function chartOfAccount()
   {
       return $this->belongsTo(ChartOfAccount::class,'expense_account_id','id');
   }

}
