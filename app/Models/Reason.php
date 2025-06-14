<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reason extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function reasonable()
    {
        return $this->morphTo();
    }
}
