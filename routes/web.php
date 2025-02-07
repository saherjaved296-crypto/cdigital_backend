<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TypeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\BudgetController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ChartOfAccountsController;
use App\Http\Controllers\Admin\BankReconcilationController;

Route::get('/', function () {
    return redirect()->to('login');
    // return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified','permission'])->name('dashboard');


Route::prefix('en')->middleware(['auth','permission'])->group(function() {
    Route::resource('users',UserController::class);
    Route::resource('role',RoleController::class);
    Route::resource('module',ModuleController::class);
    Route::resource('type',TypeController::class);
    Route::resource('company',CompanyController::class);
    // Route::resource('customer',CustomerController::class);
    Route::resource('vendor',VendorController::class);
    Route::resource('budget',BudgetController::class);
    Route::resource('bank-reconcilation',BankReconcilationController::class);
    Route::resource('group-account',VendorController::class);
    Route::resource('chart-of-accounts',ChartOfAccountsController::class);
    Route::get('/settings', [ProfileController::class, 'settings'])->name('settings.index');

});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// require __DIR__.'/auth.php';
