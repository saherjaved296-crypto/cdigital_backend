<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\ChartOfAccountRequest;
use App\Repositories\Interfaces\ChartOfAccountReportRepositoryInterface;
use App\Repositories\Interfaces\ChartOfAccountRepositoryInterface;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
    protected $chartOfAccountRepository;

    protected $chartOfAccountReportRepository; // ✅ Add this

    public function __construct(
        ChartOfAccountRepositoryInterface $chartOfAccountRepository,
        ChartOfAccountReportRepositoryInterface $chartOfAccountReportRepository
    ) {
        $this->chartOfAccountRepository = $chartOfAccountRepository;
        $this->chartOfAccountReportRepository = $chartOfAccountReportRepository;
    }

    public function index()
    {
        $chartOfAccounts = $this->chartOfAccountRepository->all();

        return ResponseHelper::success($chartOfAccounts);
    }

    public function show($id)
    {
        $chartOfAccount = $this->chartOfAccountRepository->find($id);

        return ResponseHelper::success($chartOfAccount);
    }

    public function getParent()
    {
        $chartOfAccount = $this->chartOfAccountRepository->getParent();

        return ResponseHelper::success($chartOfAccount);
    }

    public function store(ChartOfAccountRequest $request)
    {
        // return $request->all();
        $chartOfAccount = $this->chartOfAccountRepository->create($request->all());

        return ResponseHelper::success($chartOfAccount, 201);
    }

    public function update(Request $request, $id)
    {
        $chartOfAccount = $this->chartOfAccountRepository->update($id, $request->all());

        return ResponseHelper::success($chartOfAccount);
    }

    public function destroy($id)
    {
        $this->chartOfAccountRepository->delete($id);

        return ResponseHelper::success(null);
    }

    public function getChartOfAccounts($account_type = null)
    {
        $chartOfAccounts = $this->chartOfAccountRepository->getChartOfAccounts(account_type: $account_type);

        return ResponseHelper::success($chartOfAccounts);
    }

    public function getChartOfAccountAmount($account_type = null)
    {
        $chartOfAccounts = $this->chartOfAccountRepository->getChartOfAccountAmount(account_type: $account_type);

        return ResponseHelper::success($chartOfAccounts);
    }

    public function getChartOfAccountForEdit($id, $account_type = null)
    {
        $chartOfAccounts = $this->chartOfAccountRepository->getChartOfAccountForEdit($id, $account_type);

        return ResponseHelper::success($chartOfAccounts);
    }

    public function getBanks()
    {
        $banks = $this->chartOfAccountRepository->getBanks();

        return ResponseHelper::success($banks);
    }

    public function getSingleAccount()
    {
        $account = $this->chartOfAccountRepository->getSingleAccount();

        return ResponseHelper::success($account);
    }

    public function getFilteredAccounts(Request $request, $account_type = null)
    {
        $filteredAccounts = $this->chartOfAccountReportRepository->filtered($account_type);

        return ResponseHelper::success($filteredAccounts);
    }

    public function getChartOfAccountsGenral()
    {
        $filteredAccounts = $this->chartOfAccountRepository->getChartOfAccountsGenral();

        return ResponseHelper::success($filteredAccounts);
    }

    public function copyChartOfAccount(Request $request)
    {
        $response = $this->chartOfAccountRepository->copyChartOfAccount($request->all());

        if ($response['success'] == false) {
            return ResponseHelper::error($response['message'], 400);
        }

        return ResponseHelper::success($response['message'], 201);
    }

    public function getChartOfAccountByCategoryNames(Request $request)
    {
        $response = $this->chartOfAccountRepository->getChartOfAccountByCategoryName($request->get('category_name'));

        if ($response['success'] == false) {
            return ResponseHelper::error($response['message'], 400);
        }

        return ResponseHelper::success($response['data'], $response['message'], 201);
    }
}
