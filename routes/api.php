<?php

use App\Http\Controllers\AccountCategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\AllowanceController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetDepreciationController;
use App\Http\Controllers\AssetDesposalController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BankReconciliationController;
use App\Http\Controllers\BankTransferVoucherController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CbrReportsController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\ChartOfAccountReportController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CustomerAndVendorController;
use App\Http\Controllers\CustomerBankReceiptController;
use App\Http\Controllers\CustomerCreditNoteController;
use App\Http\Controllers\CustomerInvoicesReportController;
use App\Http\Controllers\CustomerRefundVoucherController;
use App\Http\Controllers\DebtorAgingReportController;
use App\Http\Controllers\DemographyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ExtentionReportController;
use App\Http\Controllers\CustomerRefundVoucherController;
use App\Http\Controllers\DemographyController;
use App\Http\Controllers\EmployeeAllowanceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDetailController;
use App\Http\Controllers\EmployeeEducationController;
use App\Http\Controllers\GlobalSettingController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\JournalVoucherController;
use App\Http\Controllers\JvReportsController;
use App\Http\Controllers\MiscReportController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\OperatingAgreementController;
use App\Http\Controllers\OtherBankPaymentController;
use App\Http\Controllers\OtherBankReceiptController;
use App\Http\Controllers\PaymentReportsController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\OtherBankPaymentController;
use App\Http\Controllers\OtherBankReceiptController;
use App\Http\Controllers\OvertimerateController;
use App\Http\Controllers\PaymentReportsController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayrollSettingController;
use App\Http\Controllers\PettyCashController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseQuotationController;
use App\Http\Controllers\PurchaseRequisitionController;
use App\Http\Controllers\PurchaseVoucherController;
// Reports
use App\Http\Controllers\PvReportsController;
use App\Http\Controllers\ReceiptsReportsController;
use App\Http\Controllers\RentalBankPaymentVoucherController;
use App\Http\Controllers\RentalExpenseVoucherController;
// Reports
use App\Http\Controllers\ReportCompleteTrialBalanceController;
use App\Http\Controllers\ReportGeneralLedgerController;
use App\Http\Controllers\ReportGLTrialBalanceController;
use App\Http\Controllers\ReportGeneralLedgerController;
use App\Http\Controllers\RequisitionTypeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SaleInvoiceController;
use App\Http\Controllers\SalesReportsController;
use App\Http\Controllers\TaxController;
use App\Http\Controllers\TaxPaymentController;
use App\Http\Controllers\TaxruleController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorBankPaymentController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\VendorDebitNoteController;
use Illuminate\Support\Facades\Route;

Route::post('v1/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthenticatedSessionController::class, 'getUser']);
});
Route::resource('user', UserController::class);
Route::get('/get-companies', [UserController::class, 'getCompanies']);
Route::get('/get-roles', [UserController::class, 'getRoles']);

Route::get('get_child_types/{parent_type_name}', [TypeController::class, 'getChildType']);
Route::resource('tax', TaxController::class);

Route::group(['prefix' => 'v1', 'middleware' => ['auth:sanctum']], function () {
    // Role and Permission
    Route::get('/role', [RoleController::class, 'index']);
    Route::get('/role/create', [RoleController::class, 'create']);
    Route::post('/role', [RoleController::class, 'store']);
    Route::get('/role/{role_id}/show', [RoleController::class, 'show']);
    Route::get('/role/{role_id}/edit', [RoleController::class, 'edit']);
    Route::put('/role/{role_id}/update', [RoleController::class, 'update']);
    Route::delete('/role/{role_id}/delete', [RoleController::class, 'destroy']);

    // Module
    Route::get('/module', [ModuleController::class, 'index']);
    Route::post('/module', [ModuleController::class, 'store']);
    Route::get('/module/{id}', [ModuleController::class, 'show']);
    Route::put('/module/{id}/update', [ModuleController::class, 'update']);
    Route::delete('/module/{id}/delete', [ModuleController::class, 'destroy']);

    // categories
    Route::get('/categories/{type?}', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{id}/update', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}/delete', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/parent-categories', [CategoryController::class, 'parentCategories']);
    Route::get('/sub-categories/{categoryId?}', [CategoryController::class, 'subCategories']);

    Route::get('/get-vendors', [PurchaseQuotationController::class, 'getVendors']);
    Route::get('/get-requisitions', [PurchaseRequisitionController::class, 'getRequisitions']);

    Route::get('/get-categories', [ItemController::class, 'getCategories']);
    Route::get('/get-items/{sub_category_id?}', [ItemController::class, 'getItems']);
    Route::get('/get-units', [ItemController::class, 'getUnits'])->name('units.index');
    Route::get('/get-sites/{id}', [PurchaseRequisitionController::class, 'getSites']);
    Route::get('/get-customers', [CustomerController::class, 'getCustomers']);
    Route::get('/get-customer-vendors/{type?}', [CustomerAndVendorController::class, 'getCustomerVendor']);
    Route::get('/get-new-vendors', [CustomerController::class, 'getNewVendors']);
    Route::get('/get-projects', [ProjectController::class, 'getProjects']);
    Route::get('/get-project-boqs/{id}', [ProjectController::class, 'getProjectBoqs']);

    // Company
    Route::get('/company', [CompanyController::class, 'index']);
    Route::post('/company/store', [CompanyController::class, 'store']);
    Route::get('/company/{company_id}', [CompanyController::class, 'show']);
    Route::get('/company/{company_id}/edit', [CompanyController::class, 'edit']);
    Route::put('/company/{company_id}/update', [CompanyController::class, 'update']);
    Route::delete('/company/{company_id}', [CompanyController::class, 'destroy']);
    Route::get('/get-companies', [CompanyController::class, 'getCompanies']);

    // Chart of Account
    Route::get('/chart-of-account', [ChartOfAccountController::class, 'index']);
    Route::post('/chart-of-account', [ChartOfAccountController::class, 'store']);
    Route::put('/chart-of-account/{chart_of_account_idd}', [ChartOfAccountController::class, 'update']);
    Route::get('/chart-of-account/{chart_of_account_id}/show', [ChartOfAccountController::class, 'show']);
    Route::get('/get-parent-chart-of-account', [ChartOfAccountController::class, 'getParent']);

    Route::get('get-single-account', [ChartOfAccountController::class, 'getSingleAccount']);
    Route::get('get-chart-of-account-by-category-name', [ChartOfAccountController::class, 'getChartOfAccountByCategoryName']);

    // Tax
    Route::get('/get-taxes', [CustomerAndVendorController::class, 'getTaxes']);
    Route::get('/get-dropdowns-items/{type?}', [TypeController::class, 'dropdownItems']);
    Route::get('/global-settings', [GlobalSettingController::class, 'index']);

    Route::resource('requisition-type', RequisitionTypeController::class);

    Route::resource('tax', TaxController::class);
    Route::resource('project', ProjectController::class);
    Route::resource('item', ItemController::class);
    Route::resource('purchase-requisition', PurchaseRequisitionController::class);
    Route::get('purchase-requisition-approve/{id}', [PurchaseRequisitionController::class, 'approve']);

    Route::resource('purchase-quotation', PurchaseQuotationController::class);
    Route::get('purchase-quotation-approve/{id}', [PurchaseQuotationController::class, 'approve']);
    Route::get('get-all-purchase-quotations', [PurchaseQuotationController::class, 'getPurchaseQuotations']);

    Route::resource('purchase-order', PurchaseOrderController::class);
    Route::get('purchase-order-approve/{id}', [PurchaseOrderController::class, 'approve']);

    Route::get('get-purchase-orders', [PurchaseOrderController::class, 'getPurchaseOrders']);

    Route::get('get-chart-of-accounts/{account_type?}', [ChartOfAccountController::class, 'getChartOfAccounts']);
    Route::get('get-chart-of-account-amount/{account_type?}', [ChartOfAccountController::class, 'getChartOfAccountAmount']);
    Route::get('get-filtered-chart-of-accounts/{account_type?}', [ChartOfAccountController::class, 'getFilteredAccounts']);

    Route::get('get-chart-of-accounts-genral', [ChartOfAccountController::class, 'getChartOfAccountsGenral']);

    Route::post('copy-chart-of-account', [ChartOfAccountController::class, 'copyChartOfAccount']);

    Route::get('get-chart-of-accounts-for-edit/{id}/{type?}', [ChartOfAccountController::class, 'getChartOfAccountForEdit']);

    Route::get('get-banks', [ChartOfAccountController::class, 'getBanks']);

    Route::get('get-taxes/{id}', [TaxController::class, 'getTaxes']);

    Route::get('get_child_types/{parent_type_name}', [TypeController::class, 'getChildType']);

    Route::get('demgraphy/{type}/{id?}', [DemographyController::class, 'getType']);

    Route::resource('customer', CustomerController::class);

    Route::resource('vendor', VendorController::class);

    Route::get('customer_vendor/{type}', [CustomerAndVendorController::class, 'index']);
    Route::post('customer_vendor/{type}', [CustomerAndVendorController::class, 'store']);
    Route::put('customer_vendor/{type}/{id}', [CustomerAndVendorController::class, 'update']);
    Route::get('customer_vendor/{type}/{id}', [CustomerAndVendorController::class, 'show']);

    Route::resource('type', TypeController::class);

    Route::get('/get-dropdowns/{type?}', [TypeController::class, 'all']);

    Route::resource('category', CategoryController::class);

    Route::resource('account-category', AccountCategoryController::class);
    Route::get('get-account-categories', [AccountCategoryController::class, 'getAccountCategories']);

    Route::resource('purchase-voucher', PurchaseVoucherController::class);
    Route::resource('bank-transfer-voucher', BankTransferVoucherController::class);
    Route::get('get-bank-transfer-vouchers', [BankTransferVoucherController::class, 'getBankTransferVouchers'])->name('getBankTransferVouchers');

    Route::post('post-bank-transfer-voucher/{id}', [BankTransferVoucherController::class, 'postBankTransferVoucher']);

    Route::resource('other-bank-payment', OtherBankPaymentController::class);
    Route::get('get-other-bank-payments', [OtherBankPaymentController::class, 'getOtherBankPayments'])->name('getOtherBankPayments');

    Route::resource('other-bank-receipt', OtherBankReceiptController::class);

    Route::get('get-other-bank-receipts', [OtherBankReceiptController::class, 'getOtherBankReceipts'])->name('getOtherBankReceipts');

    Route::get('update-other-bank-payment-status/{id}/{status}', [OtherBankPaymentController::class, 'updateOtherBankPaymentStatus']);

    Route::get('update-other-bank-receipt-status/{id}/{status}', [OtherBankReceiptController::class, 'updateOtherBankReceiptStatus']);

    // vendor-bank-payments
    Route::resource('tax-payment', TaxPaymentController::class);
    Route::get('get-tax-payments', [TaxPaymentController::class, 'getTaxPayments'])->name('getTaxPayments');

    Route::get('get-vbpv-taxes', [TaxPaymentController::class, 'getVbpvTaxes']);
    Route::get('update-tax-payment-status/{id}/{status}', [TaxPaymentController::class, 'updateTaxPaymentStatus']);

    Route::get('voucher-sub-categories', [PurchaseVoucherController::class, 'voucherSubCategories']);

    Route::post('post-purchase-voucher/{id}', [PurchaseVoucherController::class, 'postPurchaseVoucher']);

    Route::get('get-parent-types', [TypeController::class, 'getParentTypes']);

    Route::resource('vendor-bank-payment', VendorBankPaymentController::class);

    Route::post('post-vendor-bank-payment/{id}', [VendorBankPaymentController::class, 'postVendorBankPayment']);

    Route::post('post-customer-bank-receipt/{id}', [CustomerBankReceiptController::class, 'postCustomerBankReceipt']);

    Route::get('get-purchase-voucher/{id}', [VendorBankPaymentController::class, 'getPurchaseVoucher']);

    Route::get('get-purchase-vouchers', [PurchaseVoucherController::class, 'getPurchaseVouchers']);

    Route::get('get-vendor-purchase-vouchers/{id}', [VendorBankPaymentController::class, 'getVendorPurchaseVouchers']);

    Route::get('get-vendor-bank-payments', [VendorBankPaymentController::class, 'getVendorBankPayments']);

    Route::get('get-customer-bank-receipts', [CustomerBankReceiptController::class, 'getCustomerBankReceipts']);

    Route::get('get-vendor-debit-notes', [VendorDebitNoteController::class, 'getVendorDebitNotes']);

    Route::get('get-vendor-purchase-voucher-taxes/{id}', [PurchaseVoucherController::class, 'getVendorPurchaseVoucherTaxes']);

    Route::get('get-sale-invoices', [SaleInvoiceController::class, 'getSaleInvoices']);
    Route::get('/get-customer-sale-invoice/{id}', [SaleInvoiceController::class, 'getCustomerSaleInvoice']);

    Route::resource('sale-invoice', SaleInvoiceController::class);

    Route::post('post-sale-invoice/{id}', [SaleInvoiceController::class, 'postSaleInvoice']);

    // Credit Note
    Route::resource('credit-note', CustomerCreditNoteController::class);

    Route::resource('vendor-debit-note', VendorDebitNoteController::class);

    Route::post('post-vendor-debit-note/{id}', [VendorDebitNoteController::class, 'postVendorDebitNote']);

    Route::post('unpost-vendor-debit-note/{id}', [VendorDebitNoteController::class, 'unpostVendorDebitNote']);

    Route::resource('customer-refund-voucher', CustomerRefundVoucherController::class);


    //Customer Refund voucher
    Route::get('get-customer-refund-vouchers', [CustomerRefundVoucherController::class, 'getCustomerRefundVouchers']);

    Route::get('get-customer-refund-voucher-journal', [CustomerRefundVoucherController::class, 'getCustomerRefundVoucherJournal']);

    Route::get('get-credit-note/{id?}', [CustomerCreditNoteController::class, 'getCreditNotes']);

    Route::post('post-customer-refund-voucher/{id}', [CustomerRefundVoucherController::class, 'postCustomerRefundVoucher']);

    Route::resource('asset', AssetController::class);
    Route::get('get-class-wise-assets', [AssetController::class, 'getClassWiseAssets']);
    Route::get('get-account-wise-assets', [AssetController::class, 'getAccountWiseAssets']);
    Route::get('get-vehicle-assets-aging', [AssetController::class, 'getVehicleAssetsAging']);
    Route::get('get-disposed-assets', [AssetController::class, 'getDisposedAssets']);
    Route::get('get-assets-on-combined-criteria', [AssetController::class, 'getAssetsOnCombinedCriteria']);
    Route::post('approve-asset/{id}', [AssetController::class, 'approveAsset']);

    Route::get('get-assets', [AssetController::class, 'getAssets']);

    Route::resource('asset-depreciation', AssetDepreciationController::class);
    Route::get('get-depreciation-options', [AssetDepreciationController::class, 'getDepreciationOptions']);
    Route::get('get-depreciation-schedule', [AssetDepreciationController::class, 'getDepreciationScheduleReport']);

    Route::get('post-assets-depreciation/{id}', [AssetDepreciationController::class, 'postAssetDepreciation']);
    Route::get('unpost-assets-depreciation/{id}', [AssetDepreciationController::class, 'unpostAssetDepreciation']);
    Route::get('calculate-assets-depreciation', [AssetDepreciationController::class, 'calculateDepreciation']);
    Route::get('get-assets-depreciation-fys', [AssetDepreciationController::class, 'getFYs']);
    Route::get('get-other-asset-accounts', [AssetDepreciationController::class, 'getOtherAssetAccounts']);

    // /Operating Agreement
    Route::resource('operating-agreement', OperatingAgreementController::class);
    Route::post('post-operating-agreement/{id}', [OperatingAgreementController::class, 'postAgreement']);
    Route::post('unpost-operating-agreement/{id}', [OperatingAgreementController::class, 'unpostAgreement']);
    Route::get('get-agreement-dropdown-data', [OperatingAgreementController::class, 'getDropdowndata']);
    Route::post('prepare-agreement-schedule', [OperatingAgreementController::class, 'prepareAgreementSchedule']);

    Route::get('fetch-operating-rentals', [RentalExpenseVoucherController::class, 'getDueInstallments']);
    // Rental Expense Voucher

    Route::resource('rental-expense-vouchers', RentalExpenseVoucherController::class);

    // Rental Bank Payment Vouchers
    Route::resource('rental-bank-payment-vouchers', RentalBankPaymentVoucherController::class);
    Route::post('post-rental-bank-payment-voucher/{id}', [RentalBankPaymentVoucherController::class, 'postVoucher']);
    Route::post('unpost-rental-bank-payment-voucher/{id}', [RentalBankPaymentVoucherController::class, 'unpostVoucher']);
    Route::get('get-vendor-expensed-rentals/{vendor_id}', [RentalBankPaymentVoucherController::class, 'getVendorExpensedPayments']);
    Route::get('get-next-rbpv-code', [RentalBankPaymentVoucherController::class, 'getNextCode']);
    Route::get('get-rbpv-jv-accounts', [RentalBankPaymentVoucherController::class, 'getJvAcccounts']);

    // Employees
    Route::resource('employee', EmployeeController::class);
    Route::get('get-employees', [EmployeeController::class, 'getEmployees']);
Route::get('get-report-general-ledger', [ReportGeneralLedgerController::class, 'index']);
Route::group(['prefix' => 'v1', 'middleware' => ['auth:sanctum']], function () {
    // Role and Permission
    Route::get('/role', [RoleController::class, 'index']);
    Route::get('/role/create', [RoleController::class, 'create']);
    Route::post('/role', [RoleController::class, 'store']);
    Route::get('/role/{role_id}/show', [RoleController::class, 'show']);
    Route::get('/role/{role_id}/edit', [RoleController::class, 'edit']);
    Route::put('/role/{role_id}/update', [RoleController::class, 'update']);
    Route::delete('/role/{role_id}/delete', [RoleController::class, 'destroy']);

    // Module
    Route::get('/module', [ModuleController::class, 'index']);
    Route::post('/module', [ModuleController::class, 'store']);
    Route::get('/module/{module_id}/show', [ModuleController::class, 'show']);
    Route::put('/module/{module_id}/update', [ModuleController::class, 'update']);
    Route::delete('/module/{module_id}/delete', [ModuleController::class, 'destroy']);

    // categories
    Route::get('/categories/{type?}', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{id}/update', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}/delete', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/parent-categories', [CategoryController::class, 'parentCategories']);
    Route::get('/sub-categories/{categoryId?}', [CategoryController::class, 'subCategories']);

    Route::get('/get-vendors', [PurchaseQuotationController::class, 'getVendors']);
    Route::get('/get-requisitions', [PurchaseRequisitionController::class, 'getRequisitions']);

    Route::get('/get-categories', [ItemController::class, 'getCategories']);
    Route::get('/get-new-account-categories', [ItemController::class, 'getNewAccountCategories']);
    Route::get('/get-items/{sub_category_id?}', [ItemController::class, 'getItems']);
    Route::get('/get-units', [ItemController::class, 'getUnits'])->name('units.index');
    Route::get('/get-projects', [PurchaseRequisitionController::class, 'getProjects']);
    Route::get('/get-sites/{id}', [PurchaseRequisitionController::class, 'getSites']);
    Route::get('/get-customers', [CustomerController::class, 'getCustomers']);
    Route::get('/get-customer-vendors/{type?}', [CustomerAndVendorController::class, 'getCustomerVendor']);
    Route::get('/get-new-vendors', [CustomerController::class, 'getNewVendors']);
    Route::get('/get-projects', [ProjectController::class, 'getProjects']);
    Route::get('/get-project-boqs/{id}', [ProjectController::class, 'getProjectBoqs']);

    // Company
    Route::get('/company', [CompanyController::class, 'index']);
    Route::post('/company/store', [CompanyController::class, 'store']);
    Route::get('/company/{company_id}', [CompanyController::class, 'show']);
    Route::get('/company/{company_id}/edit', [CompanyController::class, 'edit']);
    Route::put('/company/{company_id}/update', [CompanyController::class, 'update']);
    Route::delete('/company/{company_id}', [CompanyController::class, 'destroy']);

    // Chart of Account
    Route::get('/chart-of-account', [ChartOfAccountController::class, 'index']);
    Route::post('/chart-of-account', [ChartOfAccountController::class, 'store']);
    Route::put('/chart-of-account/{chart_of_account_idd}', [ChartOfAccountController::class, 'update']);
    Route::get('/chart-of-account/{chart_of_account_id}/show', [ChartOfAccountController::class, 'show']);
    Route::get('/get-parent-chart-of-account', [ChartOfAccountController::class, 'getParent']);

    Route::get('get-single-account', [ChartOfAccountController::class, 'getSingleAccount']);

    // Tax
    Route::get('/get-taxes', [CustomerAndVendorController::class, 'getTaxes']);
    Route::get('/get-dropdowns-items/{type?}', [TypeController::class, 'dropdownItems']);
    Route::get('/global-settings', [GlobalSettingController::class, 'index']);

    Route::resource('requisition-type', RequisitionTypeController::class);

    Route::resource('tax', TaxController::class);
    Route::resource('project', ProjectController::class);
    Route::resource('item', ItemController::class);
    Route::resource('purchase-requisition', PurchaseRequisitionController::class);
    Route::get('purchase-requisition-approve/{id}', [PurchaseRequisitionController::class, 'approve']);

    Route::resource('purchase-quotation', PurchaseQuotationController::class);
    Route::get('get-purchase-quotation/{id}', [PurchaseQuotationController::class, 'getPurchaseQuotation']);
    Route::get('purchase-quotation-approve/{id}', [PurchaseQuotationController::class, 'approve']);
    Route::get('get-all-purchase-quotations', [PurchaseQuotationController::class, 'getPurchaseQuotations']);

    Route::resource('purchase-order', PurchaseOrderController::class);
    Route::get('purchase-order-approve/{id}', [PurchaseOrderController::class, 'approve']);
    Route::get('get-purchase-order/{id}', [PurchaseOrderController::class, 'getPurchaseOrder']);

    Route::get('get-purchase-orders', [PurchaseOrderController::class, 'getPurchaseOrders']);

    Route::get('get-chart-of-accounts/{account_type?}', [ChartOfAccountController::class, 'getChartOfAccounts']);
    Route::get('get-chart-of-account-amount/{account_type?}', [ChartOfAccountController::class, 'getChartOfAccountAmount']);

    Route::get('get-chart-of-accounts-for-edit/{id}/{type?}', [ChartOfAccountController::class, 'getChartOfAccountForEdit']);

    Route::get('get-banks', [ChartOfAccountController::class, 'getBanks']);

    Route::get('get-taxes/{id}', [TaxController::class, 'getTaxes']);

    Route::get('get_child_types/{parent_type_name}', [TypeController::class, 'getChildType']);

    Route::get('demgraphy/{type}/{id?}', [DemographyController::class, 'getType']);

    Route::resource('customer', CustomerController::class);

    Route::resource('vendor', VendorController::class);

    Route::get('customer_vendor/{type}', [CustomerAndVendorController::class, 'index']);
    Route::post('customer_vendor/{type}', [CustomerAndVendorController::class, 'store']);
    Route::put('customer_vendor/{type}/{id}', [CustomerAndVendorController::class, 'update']);
    Route::get('customer_vendor/{type}/{id}', [CustomerAndVendorController::class, 'show']);

    Route::resource('type', TypeController::class);

    Route::get('/get-dropdowns/{type?}', [TypeController::class, 'all']);

    Route::resource('category', CategoryController::class);

    Route::resource('account-category', AccountCategoryController::class);
    Route::get('get-account-categories', [AccountCategoryController::class, 'getAccountCategories']);

    Route::resource('purchase-voucher', PurchaseVoucherController::class);
    Route::resource('bank-transfer-voucher', BankTransferVoucherController::class);
    Route::get('get-bank-transfer-vouchers', [BankTransferVoucherController::class, 'getBankTransferVouchers'])->name('getBankTransferVouchers');

    Route::post('post-bank-transfer-voucher/{id}', [BankTransferVoucherController::class, 'postBankTransferVoucher']);

    Route::resource('other-bank-payment', OtherBankPaymentController::class);
    Route::get('get-other-bank-payments', [OtherBankPaymentController::class, 'getOtherBankPayments'])->name('getOtherBankPayments');

    Route::resource('other-bank-receipt', OtherBankReceiptController::class);

    Route::get('get-other-bank-receipts', [OtherBankReceiptController::class, 'getOtherBankReceipts'])->name('getOtherBankReceipts');

    Route::get('update-other-bank-payment-status/{id}/{status}', [OtherBankPaymentController::class, 'updateOtherBankPaymentStatus']);

    Route::get('update-other-bank-receipt-status/{id}/{status}', [OtherBankReceiptController::class, 'updateOtherBankReceiptStatus']);

    // vendor-bank-payments
    Route::resource('tax-payment', TaxPaymentController::class);
    Route::get('get-tax-payments', [TaxPaymentController::class, 'getTaxPayments'])->name('getTaxPayments');

    Route::get('get-vbpv-taxes', [TaxPaymentController::class, 'getVbpvTaxes']);
    Route::get('update-tax-payment-status/{id}/{status}', [TaxPaymentController::class, 'updateTaxPaymentStatus']);

    Route::get('voucher-sub-categories', [PurchaseVoucherController::class, 'voucherSubCategories']);

    Route::post('post-purchase-voucher/{id}', [PurchaseVoucherController::class, 'postPurchaseVoucher']);

    Route::get('get-parent-types', [TypeController::class, 'getParentTypes']);

    Route::resource('vendor-bank-payment', VendorBankPaymentController::class);

    Route::post('post-vendor-bank-payment/{id}', [VendorBankPaymentController::class, 'postVendorBankPayment']);

    Route::post('post-customer-bank-receipt/{id}', [CustomerBankReceiptController::class, 'postCustomerBankReceipt']);

    Route::get('get-purchase-voucher/{id}', [VendorBankPaymentController::class, 'getPurchaseVoucher']);

    Route::get('get-purchase-vouchers', [PurchaseVoucherController::class, 'getPurchaseVouchers']);

    Route::get('get-vendor-purchase-vouchers/{id}', [VendorBankPaymentController::class, 'getVendorPurchaseVouchers']);

    Route::get('get-vendor-bank-payments', [VendorBankPaymentController::class, 'getVendorBankPayments']);

    Route::get('get-customer-bank-receipts', [CustomerBankReceiptController::class, 'getCustomerBankReceipts']);

    Route::get('get-vendor-debit-notes', [VendorDebitNoteController::class, 'getVendorDebitNotes']);

    Route::get('get-vendor-purchase-voucher-taxes/{id}', [PurchaseVoucherController::class, 'getVendorPurchaseVoucherTaxes']);

    Route::get('get-sale-invoices', [SaleInvoiceController::class, 'getSaleInvoices']);
    Route::get('/get-customer-sale-invoice/{id}', [SaleInvoiceController::class, 'getCustomerSaleInvoice']);

    Route::resource('sale-invoice', SaleInvoiceController::class);

    Route::post('post-sale-invoice/{id}', [SaleInvoiceController::class, 'postSaleInvoice']);

    // Credit Note
    Route::resource('credit-note', CustomerCreditNoteController::class);

    Route::resource('vendor-debit-note', VendorDebitNoteController::class);

    Route::post('post-vendor-debit-note/{id}', [VendorDebitNoteController::class, 'postVendorDebitNote']);

    Route::resource('customer-refund-voucher', CustomerRefundVoucherController::class);

    Route::get('get-customer-refund-vouchers', [CustomerRefundVoucherController::class, 'getCustomerRefundVouchers']);

    Route::get('get-credit-note/{id?}', [CustomerCreditNoteController::class, 'getCreditNotes']);

    Route::post('post-customer-refund-voucher/{id}', [CustomerRefundVoucherController::class, 'postCustomerRefundVoucher']);

    Route::resource('asset', AssetController::class);

    Route::resource('allowance', AllowanceController::class);
    Route::get('get-allowances', [AllowanceController::class, 'getAllowances']);

    Route::resource('employee-allowance', EmployeeAllowanceController::class);

    Route::post('approve-asset/{id}', [AssetController::class, 'approveAsset']);

    Route::get('get-assets', [AssetController::class, 'getAssets']);

    Route::resource('asset-depreciation', AssetDepreciationController::class);

    Route::get('calculate-assets-accumulated-depreciation', [AssetDepreciationController::class, 'calculateDepreciation']);

    Route::resource('employee', EmployeeController::class);
    Route::get('get-employees', [EmployeeController::class, 'getEmployees']);

    // Employee Detail
    Route::get('employee-detail/{employee_id}', [EmployeeDetailController::class, 'index']);
    Route::post('store-employee-detail', [EmployeeDetailController::class, 'store']);
    Route::get('show-employee-detail/{employee_id}', [EmployeeDetailController::class, 'show']);
    Route::put('update-employee-detail/{employee_id}', [EmployeeDetailController::class, 'update']);
    Route::delete('delete-employee-detail/{id}', [EmployeeDetailController::class, 'destroy']);

    // Employee Education
    Route::get('employee-education/{employee_id}', [EmployeeEducationController::class, 'index']);
    Route::post('store-employee-education', [EmployeeEducationController::class, 'store']);
    Route::get('show-employee-education/{id}', [EmployeeEducationController::class, 'show']);
    Route::put('update-employee-education/{id}', [EmployeeEducationController::class, 'update']);
    Route::delete('delete-employee-education/{id}', [EmployeeEducationController::class, 'destroy']);

    Route::resource('overtime-rate', OvertimerateController::class);

    Route::get('get-overtime-rates', [OvertimerateController::class, 'getOvertimeRates']);

    Route::resource('tax-rule', TaxruleController::class);

    Route::get('get-tax-rules', [TaxruleController::class, 'getTaxRules']);

    // Payroll Routes
    Route::resource('payroll', PayrollController::class);
    Route::controller(PayrollController::class)->group(function () {
        Route::get('calculate-payroll', 'calculatePayroll');
        Route::post('post-payroll/{id}', 'postPayroll');
        Route::post('unpost-payroll/{id}', 'unPostPayroll');
        Route::post('reject-payroll/{id}', 'rejectPayroll');
        Route::get('get-payslips', 'getPayslips');
    });
    Route::resource('payroll-settings', PayrollSettingController::class);

    Route::resource('asset-desposal', AssetDesposalController::class);

    Route::post('post-asset-desposal/{assetDesposalId}/{categoryAccountId}', [AssetDesposalController::class, 'postAssetDesposal']);

    // Journal Voucher
    // Route::resource('journal-voucher', JournalVoucherController::class);
    Route::get('journal-voucher/{type}', [JournalVoucherController::class, 'index']);
    Route::get('journal-voucher/{type}/create', [JournalVoucherController::class, 'create']);
    Route::post('journal-voucher/{type}', [JournalVoucherController::class, 'store']);
    Route::get('journal-voucher/{type}/{id}', [JournalVoucherController::class, 'show']);
    Route::put('journal-voucher/{type}/{id}', [JournalVoucherController::class, 'update']);
    Route::delete('journal-voucher/{type}/{id}', [JournalVoucherController::class, 'destroy']);
    Route::post('post-journal-voucher/{type}/{id}', [JournalVoucherController::class, 'postJournalVoucher']);

    Route::get('get-journal-vouchers', [JournalVoucherController::class, 'getJournalVouchers']);

    Route::get('validate-cheque-number/{bank_account_id}', [BankReconciliationController::class, 'ValidateChequeNumber']);

    Route::post('post-credit-note/{id}', [CustomerCreditNoteController::class, 'postCustomerCreditNote']);

    Route::put('/global-setting/{global_setting_id}/update', [GlobalSettingController::class, 'update']);

    Route::resource('customer-bank-receipt', CustomerBankReceiptController::class);

    //
    Route::resource('petty-cash', PettyCashController::class);
    Route::get('get-petty-cashes', [PettyCashController::class, 'getPettyCahes'])->name('getPettyCahes');

    Route::post('post-petty-cash/{id}', [PettyCashController::class, 'postPettyCash']);

    Route::post('bank-reconciliation', [BankReconciliationController::class, 'update']);

    Route::get('get-bank-cheques', [BankReconciliationController::class, 'getBankCheques']);

    Route::post('reject', [GlobalSettingController::class, 'reject']);

    // Reports
    // get-report-general-ledger
    Route::get('get-report-general-ledger', [ReportGeneralLedgerController::class, 'index']);
    Route::get('pv-batch-printing', [PvReportsController::class, 'pvBatchPrinting']);
    Route::get('account-payable-aging-summery', [PvReportsController::class, 'accountPayableAgingSummery']);
    Route::get('account-payable-aging-detail', [PvReportsController::class, 'accountPayableAgingDetail']);
    Route::get('account-payable-over-credit-limit', [PvReportsController::class, 'accountPayableOverCreditLimit']);
    Route::get('account-payable-over-due-invoices', [PvReportsController::class, 'accountPayableOverDueInvoices']);
    Route::get('purchase-voucher-journal-report', [PvReportsController::class, 'purchaseVoucherJournal'])->name('purchase_voucher_journal_report');

    // Payment Reports
    Route::get('payment-detail-bank-wise', [PaymentReportsController::class, 'payment_report_bank_wise'])->name('payment_detail_bank_wise');
    Route::get('payment-detail-supplier-wise', [PaymentReportsController::class, 'payment_report_supplier_wise'])->name('payment_detail_supplier_wise');
    // payment reports using dynamic models
    Route::get('payment-journals-reports/{modelType}', [PaymentReportsController::class, 'paymentJournals'])->name('payment_reports');

    Route::get('sales-journals-reports/{modelType}', [SalesReportsController::class, 'salesJournals'])->name('salesJournals');

    Route::get('receipts-journals-reports/{modelType}', [ReceiptsReportsController::class, 'receiptsJournals'])->name('receiptsJournals');

    Route::get('gl-reports/{modelType}', [ReceiptsReportsController::class, 'GLJournals'])->name('GLJournals');

    Route::get('cbr-batch-printing', [CbrReportsController::class, 'cbrBatchPrinting']);

    Route::get('jv-batch-printing', [JvReportsController::class, 'jvBatchPrinting']);

    Route::resource('asset-desposal', AssetDesposalController::class);
    Route::get('get-next-disposal-code', [AssetDesposalController::class, 'getNexDisposalCode']);
    Route::post('post-asset-desposal/{assetDesposalId}', [AssetDesposalController::class, 'postAssetDesposal']);
    Route::post('unpost-asset-disposal/{assetDisposalId}', [AssetDesposalController::class, 'unpostAssetDisposal']);

    // Journal Voucher
    // Route::resource('journal-voucher', JournalVoucherController::class);
    Route::get('journal-voucher/{type}', [JournalVoucherController::class, 'index']);
    Route::get('journal-voucher/{type}/create', [JournalVoucherController::class, 'create']);
    Route::post('journal-voucher/{type}', [JournalVoucherController::class, 'store']);
    Route::get('journal-voucher/{type}/{id}', [JournalVoucherController::class, 'show']);
    Route::put('journal-voucher/{type}/{id}', [JournalVoucherController::class, 'update']);
    Route::delete('journal-voucher/{type}/{id}', [JournalVoucherController::class, 'destroy']);
    Route::post('post-journal-voucher/{type}/{id}', [JournalVoucherController::class, 'postJournalVoucher']);

    Route::get('get-journal-vouchers', [JournalVoucherController::class, 'getJournalVouchers'])->name('getJournalVouchers');

    Route::get('demography/{type}', [DemographyController::class, 'index']);
    Route::get('demography/{type}/create', [DemographyController::class, 'create']);
    Route::post('demography/{type}', [DemographyController::class, 'store']);
    Route::get('demography/{type}/{id}', [DemographyController::class, 'show']);
    Route::put('demography/{type}/{id}', [DemographyController::class, 'update']);
    Route::delete('demography/{type}/{id}', [DemographyController::class, 'destroy']);

    Route::get('get-demographies', [DemographyController::class, 'getDemographies']);

    Route::get('get-report-general-ledger', [ReportGeneralLedgerController::class, 'index']);

    Route::get('get-creditor-and-debitor', [ChartOfAccountReportController::class, 'index']);

    Route::get('validate-cheque-number/{bank_account_id}', [BankReconciliationController::class, 'ValidateChequeNumber']);

    Route::post('post-credit-note/{id}', [CustomerCreditNoteController::class, 'postCustomerCreditNote']);

    Route::put('/global-setting/{global_setting_id}/update', [GlobalSettingController::class, 'update']);

    Route::resource('customer-bank-receipt', CustomerBankReceiptController::class);

    //
    Route::resource('petty-cash', PettyCashController::class);
    Route::get('get-petty-cashes', [PettyCashController::class, 'getPettyCahes'])->name('getPettyCahes');

    Route::post('post-petty-cash/{id}', [PettyCashController::class, 'postPettyCash']);

    Route::post('bank-reconciliation', [BankReconciliationController::class, 'update']);

    Route::get('get-bank-cheques', [BankReconciliationController::class, 'getBankCheques']);

    Route::get('get-bank-account-balance/{bankAccountId}', [BankReconciliationController::class, 'getBankAccountBalance']);
    Route::get('get-bank-reconciliation-statement-data/{bankAccountId}', [BankReconciliationController::class, 'getBankStatement']);

    Route::post('reject', [GlobalSettingController::class, 'reject']);

    Route::get('get-records', [GlobalSettingController::class, 'getRecords']);

    Route::post('unpost', [GlobalSettingController::class, 'unpost']);

    // Reports
    // get-report-general-ledger
    Route::get('get-report-general-ledger', [ReportGeneralLedgerController::class, 'index']);
    Route::get('get-report-gl-trial-balance', [ReportGLTrialBalanceController::class, 'index']);
    Route::get('get-report-complete-trial-balance', [ReportCompleteTrialBalanceController::class, 'index']);

    Route::get('get-subsidiary-general-ledger', [ReportGeneralLedgerController::class, 'subSidiaryLedger']);

    Route::get('pv-batch-printing', [PvReportsController::class, 'pvBatchPrinting']);
    Route::get('account-payable-aging-summery', [PvReportsController::class, 'accountPayableAgingSummery']);
    Route::get('account-payable-aging-detail', [PvReportsController::class, 'accountPayableAgingDetail']);
    Route::get('account-payable-over-credit-limit', [PvReportsController::class, 'accountPayableOverCreditLimit']);
    Route::get('account-payable-over-due-invoices', [PvReportsController::class, 'accountPayableOverDueInvoices']);
    Route::get('purchase-voucher-journal-report', [PvReportsController::class, 'purchaseVoucherJournal'])->name('purchase_voucher_journal_report');

    // Payment Reports
    Route::get('payment-detail-bank-wise', [PaymentReportsController::class, 'payment_report_bank_wise'])->name('payment_detail_bank_wise');
    Route::get('payment-detail-supplier-wise', [PaymentReportsController::class, 'payment_report_supplier_wise'])->name('payment_detail_supplier_wise');

    // payment reports using dynamic models
    Route::get('payment-journals-reports/{modelType}', [PaymentReportsController::class, 'paymentJournals'])->name('payment_reports');

    Route::get('sales-journals-reports/{modelType}', [SalesReportsController::class, 'salesJournals'])->name('salesJournals');

    Route::get('receipts-journals-reports/{modelType}', [ReceiptsReportsController::class, 'receiptsJournals'])->name('receiptsJournals');

    Route::get('gl-reports/{modelType}', [ReceiptsReportsController::class, 'GLJournals'])->name('GLJournals');

    Route::get('cbr-batch-printing', [CbrReportsController::class, 'cbrBatchPrinting']);

    Route::get('obr-batch-printing', [CbrReportsController::class, 'obrBatchPrinting']);

    Route::get('jv-batch-printing', [JvReportsController::class, 'jvBatchPrinting']);

    Route::get('obp-batch-printing', [PaymentReportsController::class, 'obpBatchPrinting']);

    Route::get('vbp-batch-printing', [PaymentReportsController::class, 'vbpBatchPrinting']);

    Route::get('vdn-batch-printing', [PaymentReportsController::class, 'vdnBatchPrinting']);

    Route::get('crv-batch-printing', [PaymentReportsController::class, 'crvBatchPrinting']);

    Route::get('tpv-batch-printing', [PaymentReportsController::class, 'tpvBatchPrinting']);

    Route::get('btv-batch-printing', [PaymentReportsController::class, 'btvBatchPrinting']);

    Route::get('si-batch-printing', [SalesReportsController::class, 'siBatchPrinting']);

    Route::get('ccn-batch-printing', [SalesReportsController::class, 'ccnBatchPrinting']);

    Route::get('project-expense', [MiscReportController::class, 'projectExpense']);
    Route::get('extention-expense-report', [ExtentionReportController::class, 'index']);

    // Debtor Aging Reports
    Route::get('get-debtor-aging-summary', [DebtorAgingReportController::class, 'getDebtorAgingSummary']);
    Route::get('get-debtor-aging-details', [DebtorAgingReportController::class, 'getDebtorAgingDetails']);

    // Customer Outstanding Invoices Reports
    Route::get('get-customer-invoices-overdue', [CustomerInvoicesReportController::class, 'getCustomerOverdueInvoices']);
    Route::get('get-custommer-invoice-over-credit-limit', [CustomerInvoicesReportController::class, 'getCustomerOverCreditLimmitInvoices']);
    Route::get('get-top-ten-custommer-invoice-over-credit-limit', [CustomerInvoicesReportController::class, 'getTopTenCustomerOverCreditLimmitInvoices']);

    Route::get('get-bank-payment-journal', [CustomerInvoicesReportController::class, 'getBankPaymentJournal']);

    // User Profile routes
    Route::controller(UserController::class)->group(function () {
        Route::post('update-password/{user}', 'updatePassword');
        Route::post('update-account/{user}', 'updateAccount');
    });
});
require __DIR__.'/dashboard.php';
// Route::resource('purchase-requisition',PurchaseRequisitionController::class);
