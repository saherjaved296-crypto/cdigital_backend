<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrder extends Model
{
    use CompanyFilterTrait,softDeletes;

    protected $guarded = [];

    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class, 'purchase_order_id', 'id');
    }

    public function purchaseQuotation()
    {
        return $this->belongsTo(PurchaseQuotation::class, 'purchase_quotation_id', 'id');
    }

    public function attachment()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }
}
