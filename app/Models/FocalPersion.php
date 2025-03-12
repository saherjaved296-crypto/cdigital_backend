<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FocalPersion extends Model
{
    use softDeletes;
    protected $guarded=[];

    //
    public function project(){
        return $this->belongsTo(Projects::class);
    }
}
