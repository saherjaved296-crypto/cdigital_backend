<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeAllowance extends Model
{
    use softDeletes;
    protected $guarded = [];

    public function allowanceDetail()
    {
        return $this->belongsTo(Allowance::class, 'allowance_id', 'id');
    }
}
