<?php

namespace App\Models;

use App\Traits\CreatedByModel;
use App\Traits\Creator;
use App\Traits\UpdatedByModel;
use App\Traits\Updator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Type extends Model
{
    //
    use SoftDeletes,Creator,UpdatedByModel,Updator,CreatedByModel;
    protected $guarded=[];

    // public function parent(){
    //     // return $this->belongsTo(Type::class,'parent_id');
    //     return $this->belongsTo(Type::class);
    // }
    public function parent()
    {
        return $this->belongsTo(Type::class)->whereNull('parent_id');
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%')
            ->orWhere('description', 'like', '%' . $search . '%')
            ->orWhereHas('parent', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            });
        });
    }
    public function chart_of_account()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }
    
}
