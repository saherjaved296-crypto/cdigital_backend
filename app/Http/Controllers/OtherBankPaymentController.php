<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\OtherBankPaymentRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\OtherBankPaymentRequest;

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
        if($bankPayment['success'] == true){
            return ResponseHelper::success($bankPayment['data'],200);
        }
        return ResponseHelper::error($bankPayment['message'],400);
    }

    public function store(OtherBankPaymentRequest $request)
    {
        $bankPayment = $this->otherBankPaymentRepository->create($request->all());
        return ResponseHelper::success($bankPayment,201);
    }
    public function update(OtherBankPaymentRequest $request, $id)
    {
        // $bankPayment = $this->otherBankPaymentRepository->update($id, $request->all());
        // return ResponseHelper::success($bankPayment);
        $response = $this->otherBankPaymentRepository->update($id, $request->all());
        
        if($response['success'] == true){
            return ResponseHelper::success($response['data'],201);
        }

        return ResponseHelper::error($response['message'],400);    
    }
    public function updateOtherBankPaymentStatus($id,$status){
        $response =$this->otherBankPaymentRepository->updateOtherBankPaymentStatus($id,$status);
        return ResponseHelper::success($response);
    }
    public function destroy($id)
    {
        $this->otherBankPaymentRepository->delete($id);
        return ResponseHelper::success(null);
    }
    public function getOtherBankPayments(){
        $bankPayments = $this->otherBankPaymentRepository->getOtherBankPayments();
        if($bankPayments['success'] == true){
            return ResponseHelper::success($bankPayments['data'],200);
        }
        return ResponseHelper::error($bankPayments['message'],400);
    }
}
