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
        $response = $this->purchaseQuotationRepository->find($id);
        if($response['success'] == true){
            return ResponseHelper::success($response['data'],200);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function store(Request $request)
    {
        $purchaseQuotation = $this->purchaseQuotationRepository->create($request->all());
        if($purchaseQuotation['success'] == true){
            return ResponseHelper::success($purchaseQuotation['data'],200);
        }
        return ResponseHelper::error($purchaseQuotation['message'],400);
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

    public function getVendors()
    {
        $vendors = CustomerAndVendor::where('type', 'VENDOR')->with('chartOfAccount')->get();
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

    public function getPurchaseQuotations()
    {
        $purchaseQuotation = $this->purchaseQuotationRepository->getPurchaseQuotations();
        return ResponseHelper::success($purchaseQuotation);
    }
}
