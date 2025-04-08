<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseRequisition extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function project()
    {
        return $this->belongsTo(Projects::class, 'project_id')->select('id', 'name');
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'project_site_id')->select('id', 'name');
    }

    public function purchaseRequisitionItems()
    {
        return $this->hasMany(PurchaseRequisitionItem::class, 'purchase_requisition_id','id');
    }
}
