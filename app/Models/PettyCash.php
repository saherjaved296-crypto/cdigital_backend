<?php

namespace App\Models;

use App\Traits\Approver;
use App\Traits\Creator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PettyCash extends Model
{
    use softDeletes,Creator,Approver;
    protected $guarded=[];
    protected $with = ['creator','approver'];

    public function pettyCashItems()
    {
        return $this->hasMany(PettyCashItem::class, 'petty_cash_id','id');
    }

    public function chartOfAccount()
   {
       return $this->belongsTo(ChartOfAccount::class,'petty_cash_account_id','id');
   }
    public function attachment(){
        return $this->morphOne(Image::class,'imageable');
    }
    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }
}
