<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\TaxPaymentRepositoryInterface;
use Illuminate\Http\Request;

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

    public function store(Request $request)
    {
        $taxPayment = $this->taxPaymentRepository->create($request->all());
        return ResponseHelper::success($taxPayment,201);
    }

    public function update(Request $request, $id)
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
