<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseQuotationItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function ProjectBoqItem()
    {
        return $this->belongsTo(ProjectBoq::class, 'project_boq_item_id','id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }

   
}
