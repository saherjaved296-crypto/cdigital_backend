<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseRequisition extends Model
{
    use CompanyFilterTrait,softDeletes;

    protected $guarded = [];

    public function project()
    {
        return $this->belongsTo(Projects::class, 'project_id');
    }

    public function vendor()
    {
        return $this->belongsTo(CustomerAndVendor::class, 'vendor_id')->select('id', 'name');
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'project_site_id')->select('id', 'name');
    }

    public function purchaseRequisitionItems()
    {
        return $this->hasMany(PurchaseRequisitionItem::class, 'purchase_requisition_id', 'id');
    }

    public function purchaseRequisitionSites()
    {
        return $this->hasMany(PurchaseRequisitionSite::class, 'purchase_requisition_id', 'id');
    }

    public function purchaseVoucher()
    {
        return $this->hasOne(PurchaseVoucher::class, 'purchase_requisition_id', 'id');
    }

    public function otherBankPaymentVoucher()
    {
        return $this->hasOne(OtherBankPayment::class, 'purchase_requisition_id', 'id');
    }

    public function bankTransferVouchers()
    {
        return $this->hasMany(BankTransferVoucher::class, 'purchase_requisition_id', 'id');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id', 'id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id', 'id');
    }

    public function attachment()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }

    public function type()
    {
        return $this->belongsTo(RequisitionType::class, 'requisition_type_id', 'id');
    }
}
