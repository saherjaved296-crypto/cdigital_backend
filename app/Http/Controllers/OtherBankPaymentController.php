<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\OtherBankPaymentRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\BankPaymentRequest;

class OtherBankPaymentController extends Controller
{
    protected $otherBankPaymentRepository;

    public function __construct(OtherBankPaymentRepositoryInterface $otherBankPaymentRepository)
    {
        $this->otherBankPaymentRepository = $otherBankPaymentRepository;
    }

    public function index()
    {
        $bankPayments = $this->otherBankPaymentRepository->all();
        return ResponseHelper::success($bankPayments);
    }

    public function show($id)
    {
        $bankPayment = $this->otherBankPaymentRepository->find($id);
        return ResponseHelper::success($bankPayment);
    }

    public function store(BankPaymentRequest $request)
    {
        $bankPayment = $this->otherBankPaymentRepository->create($request->all());
        return ResponseHelper::success($bankPayment,201);
    }
    public function update(BankPaymentRequest $request, $id)
    {
        $bankPayment = $this->otherBankPaymentRepository->update($id, $request->all());
        return ResponseHelper::success($bankPayment);
    }
    public function updateOtherBankPaymentStatus($id,$status){
        $this->otherBankPaymentRepository->updateOtherBankPaymentStatus($id,$status);
        return ResponseHelper::success(null);
    }
    public function destroy($id)
    {
        $this->otherBankPaymentRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
