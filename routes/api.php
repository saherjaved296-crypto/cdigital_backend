<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ChartOfAccountsController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthenticatedSessionController::class, 'getUser']);

    // categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});
Route::resource('customer', CustomerController::class);

Route::resource('chart-of-account', ChartOfAccountsController::class);

Route::group(['prefix'=> 'v1'], function () {

    // Role and Permission
    Route::get('/roles', [RoleController::class, 'index']);
    Route::post('/roles', [RoleController::class, 'store']);
    Route::get('/role/{role_id}', [RoleController::class, 'show']);
    Route::put('/role/{role_id}', [RoleController::class, 'update']);
    Route::delete('/role/{role_id}', [RoleController::class, 'destroy']);

    // Role and Permission
    Route::get('/company', [CompanyController::class, 'index']);
    Route::post('/company', [CompanyController::class, 'store']);
    Route::get('/company/{company_id}', [CompanyController::class, 'show']);
    Route::put('/company/{company_id}', [CompanyController::class, 'update']);
    Route::delete('/company/{company_id}', [CompanyController::class, 'destroy']);
});


