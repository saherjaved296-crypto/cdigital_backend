<?php

use App\Http\Controllers\Admin\ChartOfAccountsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CustomerController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::resource('customer',CustomerController::class);
Route::resource('chart-of-account',ChartOfAccountsController::class);


