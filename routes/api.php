<?php

use App\Http\Controllers\Admin\ChartOfAccountsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProjectController;


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthenticatedSessionController::class, 'getUser']);
});
Route::resource('customer',CustomerController::class);

Route::resource('vendor',VendorController::class);

Route::resource('project',ProjectController::class);

Route::resource('chart-of-account',ChartOfAccountsController::class);

