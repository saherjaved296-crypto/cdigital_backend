<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\PurchaseOrderRepositoryInterface;

class PurchaseOrderController extends Controller
{
    protected $purchaseOrderRepository;

    public function __construct(PurchaseOrderRepositoryInterface $purchaseOrderRepository)
    {
        $this->purchaseOrderRepository = $purchaseOrderRepository;
    }

    public function index()
    {
        $purchaseOrders = $this->purchaseOrderRepository->all();
        return ResponseHelper::success($purchaseOrders);
    }

    public function show($id)
    {
        $response = $this->purchaseOrderRepository->find($id);
        if($response['success'] == true){
            return ResponseHelper::success($response['data'],200);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function store(Request $request)
    {
        $response = $this->purchaseOrderRepository->create($request->all());
        if($response['success'] == true){
            return ResponseHelper::success($response['purchaseOrder'],201);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function update(Request $request, $id)
    {
        $response = $this->purchaseOrderRepository->update($id, $request->all());
        if($response['success'] == true){
            return ResponseHelper::success($response['purchaseOrder'],200);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function destroy($id)
    {
        $this->purchaseOrderRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getPurchaseOrder($id)
    {
        $purchaseOrder = $this->purchaseOrderRepository->getPurchaseOrder($id);
        return ResponseHelper::success($purchaseOrder);
    }

    public function getPurchaseOrders()
    {
        $purchaseOrders = $this->purchaseOrderRepository->getPurchaseOrders();
        return ResponseHelper::success($purchaseOrders);
    }

    public function approve($id){
        $purchaseOrder = $this->purchaseOrderRepository->approve($id);
        return ResponseHelper::success($purchaseOrder);
    }
}
