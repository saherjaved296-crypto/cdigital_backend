<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Projects extends Model
{
    use SoftDeletes;
    protected $guarded=[];
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%')
            ->orWhere('code', 'like', '%' . $search . '%');
        });
    }
    public function focal_persons(){
        return $this->hasMany(FocalPersion::class,'project_id');
    } 
    public function project_sites(){
        return $this->hasMany(Site::class,'project_id');
    } 
    public function project_boqs(){
        return $this->hasMany(ProjectBoq::class,'project_id');
    }  
   
}
