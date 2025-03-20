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
}
