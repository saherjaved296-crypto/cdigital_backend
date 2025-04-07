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
        return ResponseHelper::success($vendorBankPayment);
    }

    public function store(Request $request)
    {
        $vendorBankPayment = $this->vendorBankPaymentRepository->create($request->all());
        return ResponseHelper::success($vendorBankPayment,201);
    }

    public function update(Request $request, $id)
    {
        $vendorBankPayment = $this->vendorBankPaymentRepository->update($id, $request->all());
        return ResponseHelper::success($vendorBankPayment);
    }

    public function destroy($id)
    {
        $this->vendorBankPaymentRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getPurchaseVouchers()
    {
        $vouchers = $this->vendorBankPaymentRepository->getPurchaseVouchers();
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
}
