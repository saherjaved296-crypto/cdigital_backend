<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleTax extends Model
{
    use softDeletes;
    protected $guarded=[];

    //

    public function sale()
    {
        return $this->belongsTo(Sale::class,'sale_id','id');
    }
    public function tax()
    {
        return $this->belongsTo(Tax::class,'tax_id','id');
    }
}
