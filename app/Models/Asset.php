<?php

namespace App\Models;

use App\Models\Image;
use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use softDeletes,CompanyFilterTrait;
    protected $guarded=[];

    //

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('description', 'like', '%' . $search . '%')
            ->orWhere('code', 'like', '%' . $search . '%');
        });
    }

    public function attachment(){
        return $this->morphOne(Image::class,'imageable');
    }
    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }
}
