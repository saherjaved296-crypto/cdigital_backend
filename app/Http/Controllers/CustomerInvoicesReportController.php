<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\CustomerInvoicesReportRepositoryInterface;
use Illuminate\Http\Request;

class CustomerInvoicesReportController extends Controller
{
    protected $customerInvoicesReportRepository;

    public function __construct(CustomerInvoicesReportRepositoryInterface $customerInvoicesReportRepository)
    {
        $this->customerInvoicesReportRepository = $customerInvoicesReportRepository;
    }

    public function getCustomerOverdueInvoices(Request $request)
    {
        $data = $this->customerInvoicesReportRepository->overdueInvoices($request->all());

        return ResponseHelper::success($data, 200);
    }

    public function getCustomerOverCreditLimmitInvoices(Request $request)
    {
        $data = $this->customerInvoicesReportRepository->overdueCreditLimitInvoices($request->all());

        return ResponseHelper::success($data, 200);
    }

    public function getTopTenCustomerOverCreditLimmitInvoices(Request $request)
    {
        $data = $this->customerInvoicesReportRepository->topTenOverdueCreditLimitInvoices($request->all());

        return ResponseHelper::success($data, 200);
    }

    public function getBankPaymentJournal(Request $request)
    {
        $data = $this->customerInvoicesReportRepository->BankPaymentJournal($request->all());

        return ResponseHelper::success($data, 200);
    }
}
