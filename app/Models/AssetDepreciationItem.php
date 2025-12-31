<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetDepreciationItem extends Model
{
    use softDeletes;

    protected $guarded = [];

    protected $appends = [
        'code',
        'description',
        'serial_number',
        'cost',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id', 'id');
    }

    public function assetDepreciation()
    {
        return $this->belongsTo(AssetDepreciation::class, 'asset_depreciation_id', 'id');
    }

    public function journalVoucher()
    {
        return $this->belongsTo(JournalVoucher::class);
    }

    protected function code(): Attribute
    {
        return Attribute::get(fn () => $this->relationLoaded('asset')
                ? $this->asset->code
                : null
        );
    }

    protected function description(): Attribute
    {
        return Attribute::get(fn () => $this->relationLoaded('asset')
                ? $this->asset->description
                : null
        );
    }

    protected function serialNumber(): Attribute
    {
        return Attribute::get(fn () => $this->relationLoaded('asset')
                ? $this->asset->serial_number
                : null
        );
    }

    protected function cost(): Attribute
    {
        return Attribute::get(fn () => $this->relationLoaded('asset')
                ? $this->asset->cost
                : null
        );
    }
}
