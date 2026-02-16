<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\TaxPaymentRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\TaxPaymentRequest;

class TaxPaymentController extends Controller
{
    protected $taxPaymentRepository;

    public function __construct(TaxPaymentRepositoryInterface $taxPaymentRepository)
    {
        $this->taxPaymentRepository = $taxPaymentRepository;
    }

    public function index()
    {
        $taxPayments = $this->taxPaymentRepository->all();
        return ResponseHelper::success($taxPayments);
    }

    public function show($id)
    {
        $taxPayment = $this->taxPaymentRepository->find($id);

        if($taxPayment['success'] == true){
            return ResponseHelper::success($taxPayment['data'],200);
        }
        return ResponseHelper::error($taxPayment['message'],400);
    }
    public function updateTaxPaymentStatus($id,$status){

        return ResponseHelper::success($this->taxPaymentRepository->updateTaxPaymentStatus($id,$status));
    }
    public function getVbpvTaxes(){
        $data = request()->all();
        $taxes = $this->taxPaymentRepository->getVbpvTaxes($data);
        return ResponseHelper::success($taxes);
    }

    public function store(TaxPaymentRequest $request)
    {
        $response = $this->taxPaymentRepository->create($request->all());
        if($response['success'] == true){
            return ResponseHelper::success($response['data'],200);
        }
        return ResponseHelper::error($response['message'],400);

    }

    public function update(TaxPaymentRequest $request, $id)
    {
        // ✅ Correct: Call update() method with both ID and data
        $response = $this->taxPaymentRepository->update($id, $request->validated());

        if ($response['success']) {
            return ResponseHelper::success($response['data'], 200);
        }
        return ResponseHelper::error($response['message'], $response['status'] ?? 400);

    }


    public function destroy($id)
    {
        $this->taxPaymentRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getTaxPayments(){
        $taxPayments = $this->taxPaymentRepository->getTaxPayments();
        if($taxPayments['success'] == true){
            return ResponseHelper::success($taxPayments['data'],200);
        }
        return ResponseHelper::error($taxPayments['message'],400);
    }
}
