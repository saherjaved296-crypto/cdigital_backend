<?php

namespace App\Models;

use App\Traits\CreatedByModel;
use App\Traits\Creator;
use App\Traits\UpdatedByModel;
use App\Traits\Updator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    //
    use CreatedByModel,Creator,SoftDeletes,UpdatedByModel,Updator;

    protected $guarded = [];

    protected $appends = ['full_name'];

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('name', 'like', '%'.$search.'%')
                ->orWhere('code', 'like', '%'.$search.'%')
                ->orWhere('legal_name', 'like', '%'.$search.'%');
        });
    }

    public function contacts()
    {
        return $this->hasMany(CompanyPhone::class, 'company_id', 'id');
    }

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function global_setting()
    {
        return $this->hasOne(GlobalSetting::class, 'company_id', 'id');
    }

    public function getFullNameAttribute()
    {
        return $this->name.($this->address ? ', '.$this->address : '');
    }
}
