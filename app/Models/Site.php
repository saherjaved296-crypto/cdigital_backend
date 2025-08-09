<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Site extends Model
{
    use softDeletes;
    protected $guarded=[];

    //
    public function project(){
        return $this->belongsTo(Projects::class);
    }

     public function purchase_requisitions(){
        return $this->hasMany(PurchaseRequisition::class,'project_site_id','id');
    }
}
