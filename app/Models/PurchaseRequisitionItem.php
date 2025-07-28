<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseRequisitionItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id','id');
    }

    public function purchaseOrderItem()
    {
        return $this->belongsTo(PurchaseOrderItem::class, 'purchase_order_item_id','id');
    }

    public function projectBoq()
    {
        return $this->belongsTo(ProjectBOQ::class, 'project_boq_id','id');
    }
    public function otherBoq()
    {
        return $this->belongsTo(OtherBOQItem::class, 'other_boq_id','id');
    }
    public function purchaseRequisition()
    {
        return $this->belongsTo(PurchaseRequisition::class, 'purchase_requisition_id','id');
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class, 'tax_id','id');
    }
}
