<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Demography extends Model
{
    use softDeletes;
    protected $guarded=[];

    //
    

    public function customers_countries()
    {
        return $this->hasMany(CustomerAndVendor::class, 'country_id');
    }
    public function customers_cities()
    {
        return $this->hasMany(CustomerAndVendor::class, 'city_id');
    }
}
