<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GlobalSetting extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function company(){
        return $this->belongsTo(Company::class);
    }
}
