<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\OtherBankReceiptRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\OtherBankReceiptRequest;



class OtherBankReceiptController extends Controller
{
    protected $otherBankReceiptRepository;

    public function __construct(OtherBankReceiptRepositoryInterface $otherBankReceiptRepository)
    {
        $this->otherBankReceiptRepository = $otherBankReceiptRepository;
    }

    public function index()
    {
        $otherBankReceipts = $this->otherBankReceiptRepository->all();
        return ResponseHelper::success($otherBankReceipts);
    }

    public function show($id)
    {
        $otherBankReceipt = $this->otherBankReceiptRepository->find($id);
        if($otherBankReceipt['success'] == true){
            return ResponseHelper::success($otherBankReceipt['data'],200);
        }
        return ResponseHelper::error($otherBankReceipt['message'],400);
    }

    public function store(OtherBankReceiptRequest $request)
    {
        $response = $this->otherBankReceiptRepository->create($request->all());
        if($response['success'] == false){
            return ResponseHelper::error($response['message'],400);
        }
        return ResponseHelper::success($response['data'],201);
    }

    public function update(OtherBankReceiptRequest $request, $id)
    {
        // $otherBankReceipt = $this->otherBankReceiptRepository->update($id, $request->all());
        // return ResponseHelper::success($otherBankReceipt);
        $response = $this->otherBankReceiptRepository->update($id, $request->all());
        if($response['success'] == true){
            return ResponseHelper::success($response);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function updateOtherBankReceiptStatus($id,$status){
       $response = $this->otherBankReceiptRepository->updateOtherBankReceiptStatus($id,$status);
       if($response['success'] == true){
            return ResponseHelper::success($response['otherBankRecepit'],200);
        }
        return ResponseHelper::error($response['message'],400);
    }

    public function destroy($id)
    {
        $this->otherBankReceiptRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getOtherBankReceipts(){
        $otherBankReceipts = $this->otherBankReceiptRepository->getOtherBankReceipts();
        if($otherBankReceipts['success'] == true){
            return ResponseHelper::success($otherBankReceipts['data'],200);
        }
        return ResponseHelper::error($otherBankReceipts['message'],400);
    }
}
