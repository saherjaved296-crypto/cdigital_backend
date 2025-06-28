<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\SaleInvoiceRepositoryInterface;
use Illuminate\Http\Request;

class SaleInvoiceController extends Controller
{
    protected $saleInvoiceRepository;

    public function __construct(SaleInvoiceRepositoryInterface $saleInvoiceRepository)
    {
        $this->saleInvoiceRepository = $saleInvoiceRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');

        $saleInvoices = $this->saleInvoiceRepository->all($itemsPerPage, $search);
        return ResponseHelper::success($saleInvoices);
    }

    public function show($id)
    {
        $saleInvoice = $this->saleInvoiceRepository->find($id);
        if($saleInvoice['success'] == true){
            return ResponseHelper::success($saleInvoice['data'],200);
        }
        return ResponseHelper::error($saleInvoice['message'],400);
    }

    public function store(Request $request)
    {
        $response = $this->saleInvoiceRepository->create($request->all());
        if($response['success'] == true){
            return ResponseHelper::success($response['saleInvoice'],201);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function update(Request $request, $id)
    {
        $response = $this->saleInvoiceRepository->update($id, $request->all());
        if($response['success'] == true){
            return ResponseHelper::success($response['saleInvoice'],200);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function destroy($id)
    {
        $this->saleInvoiceRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function postSaleInvoice($id)
    {
        $response = $this->saleInvoiceRepository->postSaleInvoice($id);
        if($response['success'] == true){
            return ResponseHelper::success($response['saleInvoice'],200);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function getSaleInvoices()
    {
        $saleInvoices = $this->saleInvoiceRepository->getSaleInvoices();

        if($saleInvoices['success'] == true){
            return ResponseHelper::success($saleInvoices['data'],200);
        }
        return ResponseHelper::error($saleInvoices['message'],400);
    }

    public function getCustomerSaleInvoice($id)
    {
        $saleInvoices = $this->saleInvoiceRepository->getCustomerSaleInvoice($id);
        return ResponseHelper::success($saleInvoices);
    }

    
}
