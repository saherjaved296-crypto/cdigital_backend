<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboards\CompanyAdminDashboardController;

Route::group(['prefix'=> 'v1/company-admin','middleware'=>['auth:sanctum']], function () {
    Route::get('widgets-data', [CompanyAdminDashboardController::class, 'widgetsData']);
});


