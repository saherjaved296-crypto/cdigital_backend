<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Taxrule extends Model
{
    use softDeletes,CompanyFilterTrait;
    protected $guarded=[];

    //
}
