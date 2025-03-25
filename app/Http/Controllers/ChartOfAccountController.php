<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\ChartOfAccountRequest;
use App\Repositories\Interfaces\ChartOfAccountRepositoryInterface;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
    protected $chartOfAccountRepository;

    public function __construct(ChartOfAccountRepositoryInterface $chartOfAccountRepository)
    {
        $this->chartOfAccountRepository = $chartOfAccountRepository;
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
        return ResponseHelper::success($chartOfAccount,201);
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

    public function getChartOfAccounts()
    {
        $chartOfAccounts = $this->chartOfAccountRepository->getChartOfAccounts();
        return ResponseHelper::success($chartOfAccounts);
    }
    public function getChartOfAccountForEdit($id){
        $chartOfAccounts = $this->chartOfAccountRepository->getChartOfAccountForEdit($id);
        return ResponseHelper::success($chartOfAccounts);
    }

    public function singleChartOfAccount($id)
    {
        return $id;
        $chartOfAccounts = $this->chartOfAccountRepository->singleChartOfAccount($id);
        return ResponseHelper::success($chartOfAccounts);
    }
}
