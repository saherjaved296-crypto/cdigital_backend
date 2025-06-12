<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use softDeletes,CompanyFilterTrait;
    protected $guarded=[];

    public function unit()
    {
        return $this->belongsTo(Type::class, 'unit_id')->select('id', 'name');
    }

    public function parentcategory()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(Category::class, 'sub_category_id');
    }
}
