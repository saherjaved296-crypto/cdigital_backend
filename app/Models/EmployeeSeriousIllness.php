<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeSeriousIllness extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function illness()
    {
        return $this->belongsTo(Type::class, 'illness_id', 'id');
    }
}
