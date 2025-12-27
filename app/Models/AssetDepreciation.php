<?php

namespace App\Models;

use App\Traits\Approver;
use App\Traits\CompanyFilterTrait;
use App\Traits\Creator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetDepreciation extends Model
{
    use Approver, CompanyFilterTrait, Creator, softDeletes;

    protected $guarded = [];

    protected $fillable = [
        'company_id',
        'code',
        'number',
        'asset_account_id',
        'financial_year',
        'description',
        'date',
        'from_date',
        'to_date',
        'asset_type',
        'approvel_date',
        'approved_by_id',
        'created_by_id',
        'updated_by_id',
        'status',
    ];

    //
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('from_date', 'like', '%'.$search.'%')
                ->orWhere('code', 'like', '%'.$search.'%');
        });
    }

    public function assetDepreciationItems()
    {
        return $this->hasMany(AssetDepreciationItem::class, 'asset_depreciation_id', 'id');
    }

    public function assetAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'asset_account_id', 'id');
    }
}
