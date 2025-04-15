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
        return $this->belongsTo(PurchaseRequisition::class, 'purchase_requisition_id');
    }

    public function purchaseQuotationItems()
    {
        return $this->hasMany(PurchaseQuotationItem::class, 'purchase_quotation_id','id');
    }

    public function vendor()
    {
        return $this->belongsTo(CustomerAndVendor::class, 'vendor_id', 'id');
    }

    public function purchaseOrders()
    {
        return $this->hasOne(PurchaseOrder::class, 'purchase_quotation_id','id');
    }

}
