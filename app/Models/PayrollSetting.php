<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use App\Traits\Creator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayrollSetting extends Model
{
    use CompanyFilterTrait, Creator,softDeletes;

    protected $guarded = [];

    protected $fillable = [
        'company_id',
        'key',
        'label',
        'type',
        'chart_of_account_id',
        'created_by_id',
        'updated_by_id',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }
}
