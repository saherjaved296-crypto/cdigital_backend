<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeDetail extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function jobTitle()
    {
        return $this->belongsTo(Type::class, 'job_title_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Type::class, 'department_id', 'id');
    }

    
}
