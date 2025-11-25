<?php

use App\Http\Controllers\Dashboards\CompanyAdminDashboardController;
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
