<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\PurchaseVoucherRequest;
use App\Repositories\Interfaces\PurchaseVoucherRepositoryInterface;
use Illuminate\Http\Request;

class PurchaseVoucherController extends Controller
{
    protected $purchaseVoucherRepository;

    public function __construct(PurchaseVoucherRepositoryInterface $purchaseVoucherRepository)
    {
        $this->purchaseVoucherRepository = $purchaseVoucherRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');

        $purchaseVouchers = $this->purchaseVoucherRepository->all($itemsPerPage, $search);
        return ResponseHelper::success($purchaseVouchers);
    }

    public function show($id)
    {
        $purchaseVoucher = $this->purchaseVoucherRepository->find($id);
        if($purchaseVoucher['success'] == true){
            return ResponseHelper::success($purchaseVoucher['data'],200);
        }
        return ResponseHelper::error($purchaseVoucher['message'],400);
    }

    public function store(PurchaseVoucherRequest $request)
    {
        $reponse = $this->purchaseVoucherRepository->create($request->all());

        if($reponse['success'] == true){
            return ResponseHelper::success($reponse['purchaseVoucher'],201);
        }

        return ResponseHelper::error($reponse['message'],400);
        
    }

    public function update(PurchaseVoucherRequest $request, $id)
    {
        // $purchaseVoucher = $this->purchaseVoucherRepository
        // return ResponseHelper::success($purchaseVoucher);
        $reponse = $this->purchaseVoucherRepository->update($id, $request->all());

        if($reponse['success'] == true){
            return ResponseHelper::success($reponse['data'],201);
        }

        return ResponseHelper::error($reponse['message'],400);
    }

    public function destroy($id)
    {
        $this->purchaseVoucherRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function voucherSubCategories()
    {
        $purchaseOrder = $this->purchaseVoucherRepository->voucherSubCategories();
        return ResponseHelper::success($purchaseOrder);
    }

    public function getVendorPurchaseVoucherTaxes($id)
    {
        $purchaseVoucherTaxes = $this->purchaseVoucherRepository->getVendorPurchaseVoucherTaxes($id);
        return ResponseHelper::success($purchaseVoucherTaxes);
    }


    public function postPurchaseVoucher($id)
    {
        $reponse = $this->purchaseVoucherRepository->postPurchaseVoucher($id);
        if($reponse['success'] == true){
            return ResponseHelper::success($reponse['purchaseVoucher'],200);
        }

        return ResponseHelper::error($reponse['message'],400);
    }
    
    public function getPurchaseVouchers()
    {
        $reponse = $this->purchaseVoucherRepository->getPurchaseVouchers();
            return ResponseHelper::success($reponse,200);

    }


}
