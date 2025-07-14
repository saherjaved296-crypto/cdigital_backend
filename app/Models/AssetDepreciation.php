<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetDepreciation extends Model
{
    use softDeletes,CompanyFilterTrait;
    protected $guarded=[];

    //
     public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('from_date', 'like', '%' . $search . '%')
                ->orWhere('code', 'like', '%' . $search . '%');
        });
    }
    public function assetDepreciationItems()
    {
        return $this->hasMany(AssetDepreciationItem::class, 'asset_depreciation_id' ,'id');
    }
    public function assetAccount()
    {
        return $this->belongsTo(ChartOfAccount::class,'asset_account_id', 'id');
    }

}
