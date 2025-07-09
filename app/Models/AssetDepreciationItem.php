<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetDepreciationItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    //

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id', 'id');
    }

    public function assetDepreciation()
    {
        return $this->belongsTo(AssetDepreciation::class, 'asset_depreciation_id', 'id');
    }
}
