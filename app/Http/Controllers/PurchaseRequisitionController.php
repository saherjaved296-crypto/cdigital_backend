<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\PurchaseRequisitionRepositoryInterface;
use Illuminate\Http\Request;

class PurchaseRequisitionController extends Controller
{
    protected $purchaseRequisitionRepository;

    public function __construct(PurchaseRequisitionRepositoryInterface $purchaseRequisitionRepository)
    {
        $this->purchaseRequisitionRepository = $purchaseRequisitionRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');

        $purchaseRequisitions = $this->purchaseRequisitionRepository->all($itemsPerPage, $search);
        return ResponseHelper::success($purchaseRequisitions);
    }

    public function show($id)
    {
        $purchaseRequisition = $this->purchaseRequisitionRepository->find($id);
        return ResponseHelper::success($purchaseRequisition);
    }

    public function store(Request $request)
    {
        $purchaseRequisition = $this->purchaseRequisitionRepository->create($request->all());
        return ResponseHelper::success($purchaseRequisition,201);
    }

    public function update(Request $request, $id)
    {
        $purchaseRequisition = $this->purchaseRequisitionRepository->update($id, $request->all());
        return ResponseHelper::success($purchaseRequisition);
    }

    public function destroy($id)
    {
        $this->purchaseRequisitionRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
