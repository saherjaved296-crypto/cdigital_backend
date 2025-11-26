<?php

use App\Http\Controllers\Dashboards\CompanyAdminDashboardController;
use App\Http\Controllers\Dashboards\DEODashboardController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1/company-admin', 'middleware' => ['auth:sanctum']], function () {
    Route::controller(CompanyAdminDashboardController::class)->group(function () {
        Route::get('widgets-data', 'widgetsData');
        Route::get('sales-vs-purchases-chart-data', 'salesVsPurchasesChartData');
        Route::get('cash-flow-trend-chart-data', 'cashFlowTrendChartData');
        Route::get('vendor-aging-analysis-chart-data', 'vendorAgingAnalysisChartData');
        Route::get('transaction-state-chart-data', 'transactionStateChartData');
    });
});

Route::group(['prefix' => 'v1/deo', 'middleware' => ['auth:sanctum']], function () {
    Route::controller(DEODashboardController::class)->group(function () {
        Route::get('pending-vouchers-count', 'getPendingVouchersCount');
        Route::get('get-recent-entries-by-user', 'getRecentEnteries');
        Route::get('get-pending-vs-completed-chart-data', 'getPendingVsCompletedChartData');
        Route::get('get-module-wise-counting-chart-data', 'getModuleWiseCountingData');

    });
});
