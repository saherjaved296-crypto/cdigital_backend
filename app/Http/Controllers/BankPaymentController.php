<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\BankPaymentRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\BankPaymentRequest;

class BankPaymentController extends Controller
{
    protected $bankPaymentRepository;

    public function __construct(BankPaymentRepositoryInterface $bankPaymentRepository)
    {
        $this->bankPaymentRepository = $bankPaymentRepository;
    }

    public function index()
    {
        $bankPayments = $this->bankPaymentRepository->all();
        return ResponseHelper::success($bankPayments);
    }

    public function show($id)
    {
        $bankPayment = $this->bankPaymentRepository->find($id);
        return ResponseHelper::success($bankPayment);
    }

    public function store(BankPaymentRequest $request)
    {
        $bankPayment = $this->bankPaymentRepository->create($request->all());
        return ResponseHelper::success($bankPayment,201);
    }
    public function update(BankPaymentRequest $request, $id)
    {
        $bankPayment = $this->bankPaymentRepository->update($id, $request->all());
        return ResponseHelper::success($bankPayment);
    }
    public function updateOtherBankPaymentStatus($id,$status){
        $this->bankPaymentRepository->updateOtherBankPaymentStatus($id,$status);
        return ResponseHelper::success(null);
    }
    public function destroy($id)
    {
        $this->bankPaymentRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
