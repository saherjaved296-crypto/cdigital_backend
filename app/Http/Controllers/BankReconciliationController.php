<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\BankReconciliationRepositoryInterface;
use Illuminate\Http\Request;

class BankReconciliationController extends Controller
{
    protected $bankReconciliationRepository;

    public function __construct(BankReconciliationRepositoryInterface $bankReconciliationRepository)
    {
        $this->bankReconciliationRepository = $bankReconciliationRepository;
    }

    public function index()
    {
        $bankReconcilations = $this->bankReconciliationRepository->all();
        return ResponseHelper::success($bankReconcilations);
    }

    public function show($id)
    {
        $bankReconcilation = $this->bankReconciliationRepository->find($id);
        return ResponseHelper::success($bankReconcilation);
    }

    public function store(Request $request)
    {
        $bankReconcilation = $this->bankReconciliationRepository->create($request->all());
        return ResponseHelper::success($bankReconcilation,201);
    }

    public function update(Request $request, $id)
    {
        $bankReconcilation = $this->bankReconciliationRepository->update($id, $request->all());
        return ResponseHelper::success($bankReconcilation);
    }

    public function destroy($id)
    {
        $this->bankReconciliationRepository->delete($id);
        return ResponseHelper::success(null);
    }
    public function ValidateChequeNumber($bank_account_id)
    {
        $response = $this->bankReconciliationRepository->ValidateChequeNumber($bank_account_id);
        if($response['success'] == false) {
            return ResponseHelper::error($response['message'], 400);
        }
        return ResponseHelper::success($response['data'],200);
    }
}
