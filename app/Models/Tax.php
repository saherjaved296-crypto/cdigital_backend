<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tax extends Model
{
    use softDeletes,CompanyFilterTrait;
    protected $guarded=[];
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%')
            ->orWhere('description', 'like', '%' . $search . '%')
            ->orWhere('from_date', 'like', '%' . $search . '%')
            ->orWhere('to_date', 'like', '%' . $search . '%');
        });
    }

    public function purchaseRequisitionItems()
    {
        return $this->hasMany(PurchaseRequisitionItem::class, 'tax_id','id');
    }

    public function companyTaxAccount(){
        return $this->belongsTo(ChartOfAccount::class, 'company_tax_account_id','id');
    }
    public function vendorTaxAccount(){
        return $this->belongsTo(ChartOfAccount::class, 'vendor_tax_account_id','id');
    }
    public function purchaseVoucherTaxes(){
        return $this->hasMany(PurchaseVoucherTax::class,'tax_id','id');
    }

}
