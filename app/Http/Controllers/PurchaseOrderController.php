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
        $purchaseOrder = $this->purchaseOrderRepository->find($id);
        return ResponseHelper::success($purchaseOrder);
    }

    public function store(Request $request)
    {
        $purchaseOrder = $this->purchaseOrderRepository->create($request->all());
        return ResponseHelper::success($purchaseOrder,201);
    }

    public function update(Request $request, $id)
    {
        $purchaseOrder = $this->purchaseOrderRepository->update($id, $request->all());
        return ResponseHelper::success($purchaseOrder);
    }

    public function destroy($id)
    {
        $this->purchaseOrderRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getPurchaseOrder($id)
    {
        $purchaseOrder = PurchaseOrder::
        with(['purchaseOrderItems.PurchaseQuotationItem.purchaseRequisitionItem.item',
            'purchaseQuotation.vendor'
        ])->findOrFail($id);
        return ResponseHelper::success($purchaseOrder);
    }
}
