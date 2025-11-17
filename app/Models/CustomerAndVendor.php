<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerAndVendor extends Model
{
    use CompanyFilterTrait,softDeletes;

    protected $guarded = [];

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('name', 'like', '%'.$search.'%')
                ->orWhere('email', 'like', '%'.$search.'%')
                ->orWhere('phone_number', 'like', '%'.$search.'%')
                ->orWhere('ntn_number', 'like', '%'.$search.'%');
        });
    }

    public function country()
    {
        return $this->belongsTo(Demography::class, 'country_id')->where('type', 'COUNTRY');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function city()
    {
        return $this->belongsTo(Demography::class, 'city_id')->where('type', 'CITY');
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'chart_of_account_id', 'id');
    }

    public function applicable_taxes()
    {
        return $this->hasMany(CustomerVendorTaxType::class, 'customer_vendor_id', 'id');
    }

    public function contactPersons()
    {
        return $this->hasMany(CustomerVendorContactPerson::class, 'customer_vendor_id', 'id');
    }

    public function sales()
    {
        return $this->hasMany(Sale::class, 'customer_id', 'id');
    }

    public function scopeCustomer($query)
    {
        return $query->where('type', 'CUSTOMER');
    }
}
