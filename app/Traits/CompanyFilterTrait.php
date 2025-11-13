<?php

// app/Scopes/AuthUserScopeTrait.php

namespace App\Traits;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait CompanyFilterTrait
{
    /**
     * @method static \Illuminate\Database\Eloquent\Builder companyFilter()
     */
    public function scopeCompanyFilter(Builder $builder)
    {
        if (Auth::user()->hasRole('Super Admin')) {
            if (request()->has('company_id')) {
                return $builder->where('company_id', request()->company_id);
            }

            return $builder;
        }

        return $builder->where('company_id', Auth::user()->company_id);
    }
}
