<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GlobalSettingController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\BankReconcilitionController;
use App\Http\Controllers\PurchaseRequisitionController;
use App\Http\Controllers\Admin\ChartOfAccountsController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;


Route::post('v1/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthenticatedSessionController::class, 'getUser']);
});
Route::resource('customer', CustomerController::class);
Route::resource('user', UserController::class);
Route::get('/get-companies', [UserController::class, 'getCompanies']);
Route::get('/get-roles', [UserController::class, 'getRoles']);

Route::resource('chart-of-account', ChartOfAccountsController::class);



// categories
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');
Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
Route::put('/categories/{id}/update', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{id}/delete', [CategoryController::class, 'destroy'])->name('categories.destroy');
Route::get('/parent-categories', [CategoryController::class, 'parentCategories']);


// items
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/{id}', [ItemController::class, 'show'])->name('items.show');
Route::post('/items/store', [ItemController::class, 'store'])->name('items.store');
Route::put('/items/{id}/update', [ItemController::class, 'update'])->name('items.update');
Route::delete('/items/{id}/delete', [ItemController::class, 'destroy'])->name('items.destroy');
Route::get('/get-categories', [ItemController::class, 'getCategories']);
Route::get('/get-items', [ItemController::class, 'getItems']);
Route::get('/units', [ItemController::class, 'getUnits'])->name('units.index');

// Purchase Requisition
Route::get('/purchase-requisition', [PurchaseRequisitionController::class, 'index'])->name('purchase-requisition.index');
Route::get('/purchase-requisition/{id}', [PurchaseRequisitionController::class, 'show'])->name('purchase-requisition.show');
Route::post('/purchase-requisition/store', [PurchaseRequisitionController::class, 'store'])->name('purchase-requisition.store');
Route::put('/purchase-requisition/{id}/update', [PurchaseRequisitionController::class, 'update'])->name('purchase-requisition.update');
Route::delete('/purchase-requisition/{id}/delete', [PurchaseRequisitionController::class, 'destroy'])->name('purchase-requisition.destroy');

// Company
Route::get('/company', [CompanyController::class, 'index']);
Route::post('/company/store', [CompanyController::class, 'store']);
Route::get('/company/{company_id}', [CompanyController::class, 'show']);
Route::get('/company/{company_id}/edit', [CompanyController::class, 'edit']);
Route::put('/company/{company_id}/update', [CompanyController::class, 'update']);
Route::delete('/company/{company_id}', [CompanyController::class, 'destroy']);

    // Role and Permission
    Route::get('/role', [RoleController::class, 'index']);
    Route::get('/role/create', [RoleController::class, 'create']);
    Route::post('/role', [RoleController::class, 'store']);
    Route::get('/role/{role_id}/show', [RoleController::class, 'show']);
    Route::get('/role/{role_id}/edit', [RoleController::class, 'edit']);
    Route::put('/role/{role_id}/update', [RoleController::class, 'update']);
    Route::delete('/role/{role_id}/delete', [RoleController::class, 'destroy']);

Route::group(['prefix'=> 'v1','middleware'=>['auth:sanctum']], function () {




    // Company
//     Route::get('/company', [CompanyController::class, 'index']);
//     Route::post('/company', [CompanyController::class, 'store']);
//     Route::get('/company/{company_id}/show', [CompanyController::class, 'show']);
//     Route::put('/company/{company_id}/update', [CompanyController::class, 'update']);
//     Route::delete('/company/{company_id}/delete', [CompanyController::class, 'destroy']);


    // Module
    Route::get('/module', [ModuleController::class, 'index']);
    Route::post('/module', [ModuleController::class, 'store']);
    Route::get('/module/{module_id}/show', [ModuleController::class, 'show']);
    Route::put('/module/{module_id}/update', [ModuleController::class, 'update']);
    Route::delete('/module/{module_id}/delete', [ModuleController::class, 'destroy']);

    // Chart of Account
    Route::get('/chart-of-account', [ChartOfAccountController::class, 'index']);
    Route::post('/chart-of-account', [ChartOfAccountController::class, 'store']);
    Route::get('/chart-of-account/{chart_of_account_id}/show', [ChartOfAccountController::class, 'show']); 
    Route::get('/get-parent-chart-of-account', [ChartOfAccountController::class, 'getParent']);

    Route::get('/global-settings', [GlobalSettingController::class, 'index']);
});
Route::get('get-company-global-setting',[GlobalSettingController::class, 'company']);

Route::put('/global-setting/{global_setting_id}/update', [GlobalSettingController::class, 'update']);
// Types
Route::get('v1/get_child_types/{parent_type_name}', [TypeController::class, 'getChildType']);
Route::resource('vendor',VendorController::class);

Route::resource('type',TypeController::class);

Route::get('get-parent-types', [TypeController::class, 'getParentTypes']);

Route::get('v1/get-countries', [TypeController::class, 'getCountries']);

Route::get('v1/get-cities', [TypeController::class, 'getCities']);

Route::resource('project',ProjectController::class);

Route::resource('bank-reconcilation',BankReconcilitionController::class);

Route::resource('chart-of-account',ChartOfAccountsController::class);

// Route::resource('purchase-requisition',PurchaseRequisitionController::class);


