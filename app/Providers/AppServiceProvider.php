<?php

namespace App\Providers;

use App\Repositories\AccountCategoryRepository;
use App\Repositories\AssetDepreciationRepository;
use App\Repositories\AssetDesposalRepository;
use App\Repositories\AssetRepository;
use App\Repositories\BankReconciliationRepository;
use App\Repositories\BankTransferVoucherRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\CbrReportsRepository;
use App\Repositories\ChartOfAccountReportRepository;
use App\Repositories\ChartOfAccountRepository;
use App\Repositories\CompanyRepository;
use App\Repositories\CustomerAndVendorRepository;
use App\Repositories\CustomerBankReceiptRepository;
use App\Repositories\CustomerCreditNoteRepository;
use App\Repositories\CustomerInvoicesReportRepository;
use App\Repositories\CustomerRefundVoucherRepository;
use App\Repositories\CustomerRepository;
use App\Repositories\DebtorAgingRepository;
use App\Repositories\DemographyRepository;
use App\Repositories\EmployeeRepository;
use App\Repositories\ExtentionReportRepository;
use App\Repositories\GlobalSettingRepository;
use App\Repositories\GLReportsRepository;
use App\Repositories\Interfaces\AccountCategoryRepositoryInterface;
use App\Repositories\Interfaces\AssetDepreciationRepositoryInterface;
use App\Repositories\Interfaces\AssetDesposalRepositoryInterface;
use App\Repositories\Interfaces\AssetRepositoryInterface;
use App\Repositories\Interfaces\BankReconciliationRepositoryInterface;
use App\Repositories\Interfaces\BankTransferVoucherRepositoryInterface;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Repositories\Interfaces\CbrReportsRepositoryInterface;
use App\Repositories\Interfaces\ChartOfAccountReportRepositoryInterface;
use App\Repositories\Interfaces\ChartOfAccountRepositoryInterface;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use App\Repositories\Interfaces\CustomerAndVendorRepositoryInterface;
use App\Repositories\Interfaces\CustomerBankReceiptRepositoryInterface;
use App\Repositories\Interfaces\CustomerCreditNoteRepositoryInterface;
use App\Repositories\Interfaces\CustomerInvoicesReportRepositoryInterface;
use App\Repositories\Interfaces\CustomerRefundVoucherRepositoryInterface;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use App\Repositories\Interfaces\DebtorAgingInterface;
use App\Repositories\Interfaces\DemographyRepositoryInterface;
use App\Repositories\Interfaces\EmployeeRepositoryInterface;
use App\Repositories\Interfaces\ExtentionReportRepositoryInterface;
use App\Repositories\Interfaces\GlobalSettingRepositoryInterface;
use App\Repositories\Interfaces\GLReportsRepositoryInterface;
use App\Repositories\Interfaces\ItemRepositoryInterface;
use App\Repositories\Interfaces\JournalVoucherRepositoryInterface;
use App\Repositories\Interfaces\JvReportsRepositoryInterface;
use App\Repositories\Interfaces\MiscReportRepositoryInterface;
use App\Repositories\Interfaces\ModuleRepositoryInterface;
use App\Repositories\Interfaces\OperatingAgreementRepositoryInterface;
use App\Repositories\Interfaces\OtherBankPaymentRepositoryInterface;
use App\Repositories\Interfaces\OtherBankReceiptRepositoryInterface;
use App\Repositories\Interfaces\PaymentReportsRepositoryInterface;
use App\Repositories\Interfaces\PettyCashRepositoryInterface;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use App\Repositories\Interfaces\PurchaseOrderRepositoryInterface;
use App\Repositories\Interfaces\PurchaseQuotationRepositoryInterface;
use App\Repositories\Interfaces\PurchaseRequisitionRepositoryInterface;
use App\Repositories\Interfaces\PurchaseVoucherRepositoryInterface;
use App\Repositories\Interfaces\PvReportsRepositoryInterface;
use App\Repositories\Interfaces\ReceiptsReportsRepositoryInterface;
use App\Repositories\Interfaces\RentalBankPaymentVoucherRepositoryInterface;
use App\Repositories\Interfaces\RentalExpenseVoucherRepositoryInterface;
use App\Repositories\Interfaces\ReportCompleteTrialBalanceRepositoryInterface;
use App\Repositories\Interfaces\ReportGeneralLedgerRepositoryInterface;
use App\Repositories\Interfaces\ReportGLTrialBalanceRepositoryInterface;
use App\Repositories\Interfaces\RequisitionTypeRepositoryInterface;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Repositories\Interfaces\SaleInvoiceRepositoryInterface;
use App\Repositories\Interfaces\SalesReportsRepositoryInterface;
use App\Repositories\Interfaces\TaxPaymentRepositoryInterface;
use App\Repositories\Interfaces\TaxRepositoryInterface;
use App\Repositories\Interfaces\TypeRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\VendorBankPaymentRepositoryInterface;
use App\Repositories\Interfaces\VendorDebitNoteRepositoryInterface;
use App\Repositories\Interfaces\VendorRepositoryInterface;
use App\Repositories\ItemRepository;
use App\Repositories\JournalVoucherRepository;
use App\Repositories\JvReportsRepository;
use App\Repositories\MiscReportRepository;
use App\Repositories\ModuleRepository;
use App\Repositories\OperatingAgreementRepository;
use App\Repositories\OtherBankPaymentRepository;
use App\Repositories\OtherBankReceiptRepository;
use App\Repositories\PaymentReportsRepository;
use App\Repositories\PettyCashRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\PurchaseOrderRepository;
use App\Repositories\PurchaseQuotationRepository;
use App\Repositories\PurchaseRequisitionRepository;
use App\Repositories\PurchaseVoucherRepository;
use App\Repositories\PvReportsRepository;
use App\Repositories\ReceiptsReportsRepository;
use App\Repositories\RentalBankPaymentVoucherRepository;
use App\Repositories\RentalExpenseVoucherRepository;
use App\Repositories\ReportCompleteTrialBalanceRepository;
use App\Repositories\ReportGeneralLedgerRepository;
use App\Repositories\ReportGLTrialBalanceRepository;
use App\Repositories\RequisitionTypeRepository;
use App\Repositories\RoleRepository;
use App\Repositories\SaleInvoiceRepository;
use App\Repositories\SalesReportsRepository;
use App\Repositories\TaxPaymentRepository;
use App\Repositories\TaxRepository;
use App\Repositories\TypeRepository;
use App\Repositories\UserRepository;
use App\Repositories\VendorBankPaymentRepository;
use App\Repositories\VendorDebitNoteRepository;
use App\Repositories\VendorRepository;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
        $this->app->bind(VendorRepositoryInterface::class, VendorRepository::class);
        $this->app->bind(ProjectRepositoryInterface::class, ProjectRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(ItemRepositoryInterface::class, ItemRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(CompanyRepositoryInterface::class, CompanyRepository::class);
        $this->app->bind(ModuleRepositoryInterface::class, ModuleRepository::class);
        $this->app->bind(TypeRepositoryInterface::class, TypeRepository::class);
        $this->app->bind(GlobalSettingRepositoryInterface::class, GlobalSettingRepository::class);
        $this->app->bind(ChartOfAccountRepositoryInterface::class, ChartOfAccountRepository::class);
        $this->app->bind(PurchaseRequisitionRepositoryInterface::class, PurchaseRequisitionRepository::class);
        $this->app->bind(PurchaseQuotationRepositoryInterface::class, PurchaseQuotationRepository::class);
        $this->app->bind(PurchaseOrderRepositoryInterface::class, PurchaseOrderRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(DemographyRepositoryInterface::class, DemographyRepository::class);
        $this->app->bind(AccountCategoryRepositoryInterface::class, AccountCategoryRepository::class);
        $this->app->bind(PurchaseVoucherRepositoryInterface::class, PurchaseVoucherRepository::class);
        $this->app->bind(OtherBankPaymentRepositoryInterface::class, OtherBankPaymentRepository::class);
        $this->app->bind(VendorBankPaymentRepositoryInterface::class, VendorBankPaymentRepository::class);
        $this->app->bind(SaleInvoiceRepositoryInterface::class, SaleInvoiceRepository::class);
        $this->app->bind(BankTransferVoucherRepositoryInterface::class, BankTransferVoucherRepository::class);
        $this->app->bind(TaxPaymentRepositoryInterface::class, TaxPaymentRepository::class);
        $this->app->bind(CustomerCreditNoteRepositoryInterface::class, CustomerCreditNoteRepository::class);
        $this->app->bind(CustomerBankReceiptRepositoryInterface::class, CustomerBankReceiptRepository::class);
        $this->app->bind(OtherBankReceiptRepositoryInterface::class, OtherBankReceiptRepository::class);
        $this->app->bind(CustomerAndVendorRepositoryInterface::class, CustomerAndVendorRepository::class);
        $this->app->bind(JournalVoucherRepositoryInterface::class, JournalVoucherRepository::class);
        $this->app->bind(VendorDebitNoteRepositoryInterface::class, VendorDebitNoteRepository::class);
        $this->app->bind(PettyCashRepositoryInterface::class, PettyCashRepository::class);
        $this->app->bind(CustomerRefundVoucherRepositoryInterface::class, CustomerRefundVoucherRepository::class);
        $this->app->bind(RequisitionTypeRepositoryInterface::class, RequisitionTypeRepository::class);
        $this->app->bind(TaxRepositoryInterface::class, TaxRepository::class);
        $this->app->bind(ReportGeneralLedgerRepositoryInterface::class, ReportGeneralLedgerRepository::class);
        $this->app->bind(BankReconciliationRepositoryInterface::class, BankReconciliationRepository::class);
        $this->app->bind(PvReportsRepositoryInterface::class, PvReportsRepository::class);
        $this->app->bind(PaymentReportsRepositoryInterface::class, PaymentReportsRepository::class);
        $this->app->bind(SalesReportsRepositoryInterface::class, SalesReportsRepository::class);
        $this->app->bind(ReceiptsReportsRepositoryInterface::class, ReceiptsReportsRepository::class);
        $this->app->bind(GLReportsRepositoryInterface::class, GLReportsRepository::class);
        $this->app->bind(EmployeeRepositoryInterface::class, EmployeeRepository::class);
        $this->app->bind(AssetRepositoryInterface::class, AssetRepository::class);
        $this->app->bind(AssetDesposalRepositoryInterface::class, AssetDesposalRepository::class);
        $this->app->bind(AssetDepreciationRepositoryInterface::class, AssetDepreciationRepository::class);
        $this->app->bind(ChartOfAccountReportRepositoryInterface::class, ChartOfAccountReportRepository::class);
        $this->app->bind(ReportGLTrialBalanceRepositoryInterface::class, ReportGLTrialBalanceRepository::class);
        $this->app->bind(CbrReportsRepositoryInterface::class, CbrReportsRepository::class);
        $this->app->bind(JvReportsRepositoryInterface::class, JvReportsRepository::class);
        $this->app->bind(ReportCompleteTrialBalanceRepositoryInterface::class, ReportCompleteTrialBalanceRepository::class);
        $this->app->bind(MiscReportRepositoryInterface::class, MiscReportRepository::class);
        $this->app->bind(ExtentionReportRepositoryInterface::class, ExtentionReportRepository::class);
        $this->app->bind(DebtorAgingInterface::class, DebtorAgingRepository::class);
        $this->app->bind(CustomerInvoicesReportRepositoryInterface::class, CustomerInvoicesReportRepository::class);
        $this->app->bind(OperatingAgreementRepositoryInterface::class, OperatingAgreementRepository::class);
        $this->app->bind(RentalExpenseVoucherRepositoryInterface::class, RentalExpenseVoucherRepository::class);
        $this->app->bind(RentalBankPaymentVoucherRepositoryInterface::class, RentalBankPaymentVoucherRepository::class);
    }

    /*
        $this->app->bind(EmployeeDetailRepositoryInterface::class, EmployeeDetailRepository::class);
        $this->app->bind(EmployeeEducationRepositoryInterface::class, EmployeeEducationRepository::class);
        $this->app->bind(OvertimerateRepositoryInterface::class, OvertimerateRepository::class);
        $this->app->bind(AllowanceRepositoryInterface::class, AllowanceRepository::class);
        $this->app->bind(TaxruleRepositoryInterface::class, TaxruleRepository::class);
        $this->app->bind(EmployeeAllowanceRepositoryInterface::class, EmployeeAllowanceRepository::class);
        $this->app->bind(PayrollRepositoryInterface::class, PayrollRepository::class);
        $this->app->bind(PayrollSettingRepositoryInterface::class, PayrollSettingRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Paginator::useBootstrapFive();
    }
}
