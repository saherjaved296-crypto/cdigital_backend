<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrderItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function purchaseQuotationItem()
    {
        return $this->belongsTo(PurchaseQuotationItem::class, 'purchase_quotation_item_id','id');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id','id');
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class, 'tax_id','id');
    }
}
