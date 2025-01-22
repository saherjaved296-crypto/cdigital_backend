<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permission extends Model
{
    use HasFactory;
    protected $guarded=[];

    protected $table = 'permissions';

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function rolePermission()
    {
        return $this->hasMany(RolePermission::class);
    }

    //
}
