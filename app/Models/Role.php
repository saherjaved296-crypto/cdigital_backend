<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use CompanyFilterTrait;
    protected $guarded=[];

    //
}
