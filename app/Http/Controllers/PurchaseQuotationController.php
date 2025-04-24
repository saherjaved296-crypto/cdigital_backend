<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\CustomerAndVendor;
use App\Models\PurchaseRequisition;
use App\Repositories\Interfaces\PurchaseQuotationRepositoryInterface;
use Illuminate\Http\Request;

class PurchaseQuotationController extends Controller
{
    protected $purchaseQuotationRepository;

    public function __construct(PurchaseQuotationRepositoryInterface $purchaseQuotationRepository)
    {
        $this->purchaseQuotationRepository = $purchaseQuotationRepository;
    }

    public function index()
    {
        $purchaseQuotations = $this->purchaseQuotationRepository->all();
        return ResponseHelper::success($purchaseQuotations);
    }

    public function show($id)
    {
        $purchaseQuotation = $this->purchaseQuotationRepository->find($id);
        return ResponseHelper::success($purchaseQuotation);
    }

    public function store(Request $request)
    {
        $purchaseQuotation = $this->purchaseQuotationRepository->create($request->all());
        return ResponseHelper::success($purchaseQuotation,201);
    }

    public function update(Request $request, $id)
    {
        $purchaseQuotation = $this->purchaseQuotationRepository->update($id, $request->all());
        return ResponseHelper::success($purchaseQuotation);
    }

    public function approve($id){
        $purchaseQuotation = $this->purchaseQuotationRepository->approve($id);
        return ResponseHelper::success($purchaseQuotation);
    }
   

    public function destroy($id)
    {
        $this->purchaseQuotationRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getRequisitions()
    {
        $requisitions = PurchaseRequisition::where('status', 'APPROVED')->with(['purchaseRequisitionItems.item', 'project', 'site'])->get();
        return response()->json($requisitions);
    }

    public function getVendors()
    {
        $vendors = CustomerAndVendor::where('type', 'VENDOR')
        ->whereHas('chartOfAccount')->with('chartOfAccount')
        ->get();
        return response()->json($vendors);
    }

    public function getCustomers()
    {
        $customers = CustomerAndVendor::where('type', 'CUSTOMER')
        ->whereHas('chartOfAccount')->with('chartOfAccount')
        ->get();
        return response()->json($customers);
    }
    
    public function getPurchaseQuotation($id)
    {
        $purchaseQuotation = $this->purchaseQuotationRepository->getPurchaseQuotation($id);
        return ResponseHelper::success($purchaseQuotation);
    }
}
