<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeEducation extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function attachment(){
        return $this->morphOne(Image::class,'imageable');
    }

    public function educationLevel(){
        return $this->belongsTo(Type::class,'education_level_id', 'id');
    }
}
