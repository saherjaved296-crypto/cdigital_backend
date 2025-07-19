<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeDeficiency extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function deficiency()
    {
        return $this->belongsTo(Type::class, 'deficiency_id', 'id');
    }
}
