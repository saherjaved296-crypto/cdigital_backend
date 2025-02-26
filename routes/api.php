<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ChartOfAccountsController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthenticatedSessionController::class, 'getUser']);

    
});
Route::resource('customer', CustomerController::class);

Route::resource('chart-of-account', ChartOfAccountsController::class);

// categories
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');
Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
Route::put('/categories/{id}/update', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{id}/delete', [CategoryController::class, 'destroy'])->name('categories.destroy');
// items
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/{id}', [ItemController::class, 'show'])->name('items.show');
Route::post('/items/store', [ItemController::class, 'store'])->name('items.store');
Route::put('/items/{id}/update', [ItemController::class, 'update'])->name('items.update');
Route::delete('/items/{id}/delete', [ItemController::class, 'destroy'])->name('items.destroy');

Route::get('/units', [ItemController::class, 'getUnits'])->name('units.index');

