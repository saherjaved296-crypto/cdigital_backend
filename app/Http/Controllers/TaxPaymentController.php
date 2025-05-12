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
        return ResponseHelper::success($taxPayment);
    }
    public function getVendorBankPayments(){
        $vendorBankPayments = $this->taxPaymentRepository->getVendorBankPayments();
        return ResponseHelper::success($vendorBankPayments);
    }
    public function updateTaxPaymentStatus($id,$status){
        $this->taxPaymentRepository->updateTaxPaymentStatus($id,$status);
        return ResponseHelper::success(null);
    }
    public function getVbpvTaxes(){
        $taxes = $this->taxPaymentRepository->getVbpvTaxes();
        return ResponseHelper::success($taxes);
    }

    public function store(TaxPaymentRequest $request)
    {
        $taxPayment = $this->taxPaymentRepository->create($request->all());
        return ResponseHelper::success($taxPayment,201);
    }

    public function update(TaxPaymentRequest $request, $id)
    {
        $taxPayment = $this->taxPaymentRepository->update($id, $request->all());
        return ResponseHelper::success($taxPayment);
    }

    public function destroy($id)
    {
        $this->taxPaymentRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
