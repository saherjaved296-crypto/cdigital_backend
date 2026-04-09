<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CompanyFilterTrait;

class Overtimerate extends Model
{
    use softDeletes, CompanyFilterTrait;
    protected $guarded=[];

    public function attachment(){
        return $this->morphOne(Image::class,'imageable');
    }
}
