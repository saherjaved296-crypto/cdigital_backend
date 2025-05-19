<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PvVbpvTax extends Model
{
    use softDeletes;
    protected $guarded=[];

    //

    public function pvVbpv()
    {
        return $this->belongsTo(PvVbpv::class,'pv_vbpv_id','id');
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class, 'tax_id','id');
    }
}
