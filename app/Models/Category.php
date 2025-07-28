<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use softDeletes,CompanyFilterTrait;
    protected $guarded=[];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id');
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'chart_of_account_id', 'id');
    }

    
}
