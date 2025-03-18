<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseQuotation extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function purchase_requisition()
    {
        return $this->belongsTo(PurchaseRequisition::class, 'purchase_requisition_id')->select('id', 'title');
    }

    public function items()
    {
        return $this->hasMany(PurchaseRequisitionItem::class, 'purchase_requisition_id');
    }
}
