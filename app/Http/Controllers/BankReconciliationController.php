<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\BankReconciliationRepositoryInterface;
use Illuminate\Http\Request;

class BankReconciliationController extends Controller
{
    protected BankReconciliationRepositoryInterface $bankReconciliationRepository;

    public function __construct(BankReconciliationRepositoryInterface $bankReconciliationRepository)
    {
        $this->bankReconciliationRepository = $bankReconciliationRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');

        $bankReconciliations = $this->bankReconciliationRepository->all($itemsPerPage, $search);
        return ResponseHelper::success($bankReconciliations);
    }

    public function update(Request $request)
    {
        $bankReconcilation = $this->bankReconciliationRepository->update($request->all());
        return ResponseHelper::success($bankReconcilation,200);
    }

    public function ValidateChequeNumber($bank_account_id)
    {
        $response = $this->bankReconciliationRepository->ValidateChequeNumber($bank_account_id);
        if($response['success'] == false) {
            return ResponseHelper::error($response['message'], 400);
        }
        return ResponseHelper::success($response['data'],200);
    }

    public function getBankCheques()
    {
        $type = request('type');
        $bankCheques = $this->bankReconciliationRepository->getBankCheques($type);
        return ResponseHelper::success($bankCheques);
    }

    public function getBankAccountBalance($bankAccountId)
    {
        $bankCheques = $this->bankReconciliationRepository->getBankAccountBalance($bankAccountId);
        return ResponseHelper::success($bankCheques);
    }

    public function getBankStatement(string $bankAccountId)
    {
        $data = request()->all();
        $statement = $this->bankReconciliationRepository->getBankStatement($bankAccountId, $data);
        return ResponseHelper::success($statement);
    }
}
