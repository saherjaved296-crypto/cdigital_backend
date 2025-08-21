<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseQuotation extends Model
{
    use softDeletes,CompanyFilterTrait;
    protected $guarded=[];


    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }
    public function vendor()
    {
        return $this->belongsTo(CustomerAndVendor::class, 'vendor_id', 'id');
    }

    public function project()
    {
        return $this->belongsTo(Projects::class, 'project_id', 'id');
    }
    public function purchaseQuotationItems()
    {
        return $this->hasMany(PurchaseQuotationItem::class, 'purchase_quotation_id','id');
    }
    public function boqsQuotationItems()
    {
        return $this->hasMany(PurchaseQuotationItem::class, 'purchase_quotation_id','id')->whereNull('item_id');
    }
    public function nonBoqsQuotationItems()
    {
        return $this->hasMany(PurchaseQuotationItem::class, 'purchase_quotation_id','id')->whereNull('project_boq_item_id');
    }

    

    

    public function purchaseOrders()
    {
        return $this->hasOne(PurchaseOrder::class, 'purchase_quotation_id','id');
    }
    public function attachment(){
        return $this->morphOne(Image::class,'imageable');
    }

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }


}
