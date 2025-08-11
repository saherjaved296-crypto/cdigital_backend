<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectBoq extends Model
{
    use softDeletes;
    protected $guarded=[];
    //
    public function project(){
        return $this->belongsTo(Projects::class,'project_id','id');
    }

    public function item(){
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }

    public function purchase_quotation_items()
    {
        return $this->hasMany(PurchaseQuotationItem::class, 'project_boq_item_id', 'id');
    }
}
