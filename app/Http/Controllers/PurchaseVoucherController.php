<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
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
        return ResponseHelper::success($purchaseVoucher);
    }

    public function store(Request $request)
    {
        $purchaseVoucher = $this->purchaseVoucherRepository->create($request->all());
        return ResponseHelper::success($purchaseVoucher,201);
    }

    public function update(Request $request, $id)
    {
        $purchaseVoucher = $this->purchaseVoucherRepository->update($id, $request->all());
        return ResponseHelper::success($purchaseVoucher);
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


    public function postPurchaseVoucher($id)
    {
        $purchaseVoucher = $this->purchaseVoucherRepository->postPurchaseVoucher($id);
        return ResponseHelper::success($purchaseVoucher);
    }


}
