<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\CustomerBankReceiptRepositoryInterface;
use Illuminate\Http\Request;

class CustomerBankReceiptController extends Controller
{
    protected $customerBankReceiptRepository;

    public function __construct(CustomerBankReceiptRepositoryInterface $customerBankReceiptRepository)
    {
        $this->customerBankReceiptRepository = $customerBankReceiptRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');

        $customerBankReceipts = $this->customerBankReceiptRepository->all($itemsPerPage, $search);
        return ResponseHelper::success($customerBankReceipts);
    }

    public function show($id)
    {
        $customerBankReceipt = $this->customerBankReceiptRepository->find($id);
        if($customerBankReceipt['success'] == true){
            return ResponseHelper::success($customerBankReceipt['data'],200);
        }
        return ResponseHelper::error($customerBankReceipt['message'],400);
    }

    public function store(Request $request)
    {
        $response = $this->customerBankReceiptRepository->create($request->all());
        if($response['success'] == true){
            return ResponseHelper::success($response['customerBankReceipt'],201);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function update(Request $request, $id)
    {
        $response = $this->customerBankReceiptRepository->update($id, $request->all());
        if($response['success'] == true){
            return ResponseHelper::success($response['customerBankReceipt'],200);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function postCustomerBankReceipt($id)
    {
        $response = $this->customerBankReceiptRepository->postCustomerBankReceipt($id);
        if($response['success'] == true){
            return ResponseHelper::success($response['customerBankReceipt'],200);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function destroy($id)
    {
        $this->customerBankReceiptRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getCustomerBankReceipts(){
        $customerBankReceipts = $this->customerBankReceiptRepository->getCustomerBankReceipts();
        if($customerBankReceipts['success'] == true){
            return ResponseHelper::success($customerBankReceipts['data'],200);
        }
        return ResponseHelper::error($customerBankReceipts['message'],400);
    }
}
