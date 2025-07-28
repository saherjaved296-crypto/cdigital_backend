<?php

namespace App\Models;

use App\Models\Image;
use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use softDeletes, CompanyFilterTrait;
    protected $guarded = [];

    //

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('description', 'like', '%' . $search . '%')
                ->orWhere('code', 'like', '%' . $search . '%');
        });
    }

    public function attachment()
    {
        return $this->morphOne(Image::class, 'imageable');
    }
    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }

    public function assetAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'asset_account_id', 'id')->where('type', 'DETAIL');
    }

    public function assetExpenseAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'expense_account_id', 'id')->where('type', 'DETAIL');
    }

    public function asseetAccumulatedDepreciationAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'depreciation_account_id', 'id')->where('type', 'DETAIL');
    }

    public function desposal()
    {
        return $this->hasOne(AssetDesposal::class, 'asset_id', 'id');
    }

    public function assetClass()
    {
        return $this->belongsTo(Type::class, 'class_id', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function custodian()
    {
        return $this->belongsTo(Employee::class, 'custodian_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Type::class, 'department_id', 'id');
    }

    public function location()
    {
        return $this->belongsTo(Type::class, 'location_id', 'id');
    }

    public function purchaseVoucher()
    {
        return $this->belongsTo(PurchaseVoucher::class, 'purchase_voucher_id', 'id');
    }

    public function vehicleMake()
    {
        return $this->belongsTo(Type::class, 'vehicle_make_id', 'id');
    }
    public function vehicleModel()
    {
        return $this->belongsTo(Type::class, 'vehicle_model_id', 'id');
    }
    public function vehicleType()
    {
        return $this->belongsTo(Type::class, 'vehicle_type_id', 'id');
    }

    public function assetDepreciationItems()
    {
        return $this->hasMany(AssetDepreciationItem::class, 'asset_id', 'id');
    }
}
