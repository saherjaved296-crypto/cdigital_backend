<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\VendorBankPaymentRepositoryInterface;
use Illuminate\Http\Request;

class VendorBankPaymentController extends Controller
{
    protected $vendorBankPaymentRepository;

    public function __construct(VendorBankPaymentRepositoryInterface $vendorBankPaymentRepository)
    {
        $this->vendorBankPaymentRepository = $vendorBankPaymentRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');

        $vendorBankPayments = $this->vendorBankPaymentRepository->all($itemsPerPage, $search);
        return ResponseHelper::success($vendorBankPayments);
    }

    public function show($id)
    {
        $vendorBankPayment = $this->vendorBankPaymentRepository->find($id);
        if($vendorBankPayment['success'] == true){
            return ResponseHelper::success($vendorBankPayment['data'],200);
        }
        return ResponseHelper::error($vendorBankPayment['message'],400);
    }

    public function store(Request $request)
    {
        $response = $this->vendorBankPaymentRepository->create($request->all());
        if($response['success'] == true){
            return ResponseHelper::success($response['vendorBankPayment'],201);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function update(Request $request, $id)
    {
        $response = $this->vendorBankPaymentRepository->update($id, $request->all());
        if($response['success'] == true){
            return ResponseHelper::success($response['vendorBankPayment'],200);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function destroy($id)
    {
        $this->vendorBankPaymentRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getPurchaseVoucher($id)
    {
        $vouchers = $this->vendorBankPaymentRepository->getPurchaseVoucher($id);
        return ResponseHelper::success($vouchers);
    }

    public function getVendorPurchaseVouchers($id)
    {
        $vouchers = $this->vendorBankPaymentRepository->getVendorPurchaseVouchers($id);
        return ResponseHelper::success($vouchers);
    }

    public function postVendorBankPayment($id)
    {
        $response = $this->vendorBankPaymentRepository->postVendorBankPayment($id);
        if($response['success'] == true){
            return ResponseHelper::success($response['vendorBankPayment'],200);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function getVendorBankPayments(){
        $vendorBankPayments = $this->vendorBankPaymentRepository->getVendorBankPayments();
        return ResponseHelper::success($vendorBankPayments);
    }
    
    public function getPostedVendorBankPayments(){
        $vendorBankPayments = $this->vendorBankPaymentRepository->getPostedVendorBankPayments();
        if($vendorBankPayments['success'] == true){
            return ResponseHelper::success($vendorBankPayments['data'],200);
        }
        return ResponseHelper::error($vendorBankPayments['message'],400);
    }
}
