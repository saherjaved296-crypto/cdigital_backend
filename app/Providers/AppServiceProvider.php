<?php

namespace App\Providers;

use App\Models\GlobalSetting;
use App\Repositories\ChartOfAccountRepository;
use App\Repositories\ItemRepository;
use App\Repositories\RoleRepository;
use App\Repositories\TypeRepository;
use Illuminate\Pagination\Paginator;
use App\Repositories\ModuleRepository;
use App\Repositories\CompanyRepository;
use Illuminate\Support\ServiceProvider;
use App\Repositories\CategoryRepository;
use App\Repositories\GlobalSettingRepository;
use App\Repositories\Interfaces\ItemRepositoryInterface;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Repositories\Interfaces\TypeRepositoryInterface;
use App\Repositories\Interfaces\ModuleRepositoryInterface;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Repositories\Interfaces\ChartOfAccountRepositoryInterface;
use App\Repositories\Interfaces\GlobalSettingRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(ItemRepositoryInterface::class, ItemRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(CompanyRepositoryInterface::class, CompanyRepository::class);
        $this->app->bind(ModuleRepositoryInterface::class, ModuleRepository::class);
        $this->app->bind(TypeRepositoryInterface::class, TypeRepository::class);
        $this->app->bind(GlobalSettingRepositoryInterface::class, GlobalSettingRepository::class);
        $this->app->bind(ChartOfAccountRepositoryInterface::class, ChartOfAccountRepository::class);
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
