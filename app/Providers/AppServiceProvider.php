<?php

namespace App\Providers;

use App\Repositories\RoleRepository;
use Illuminate\Pagination\Paginator;
use App\Repositories\CompanyRepository;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Repositories\Interfaces\CompanyRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(CompanyRepositoryInterface::class, CompanyRepository::class);
    }

    /**
     * Bootstrap any application services. 
     */
    public function boot(): void
    {
        //
        Paginator::useBootstrapFive();
    }
}
