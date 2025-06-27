<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\BankTransferVoucherRepositoryInterface;
use Illuminate\Http\Request;

class BankTransferVoucherController extends Controller
{
    protected $bankTransferVoucherRepository;

    public function __construct(BankTransferVoucherRepositoryInterface $bankTransferVoucherRepository)
    {
        $this->bankTransferVoucherRepository = $bankTransferVoucherRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $bankTransferVouchers = $this->bankTransferVoucherRepository->all($itemsPerPage, $search);
        return ResponseHelper::success($bankTransferVouchers);
    }

    public function show($id)
    {
        $bankTransferVoucher = $this->bankTransferVoucherRepository->find($id);
        if($bankTransferVoucher['success'] == true){
            return ResponseHelper::success($bankTransferVoucher['data'],200);
        }

        return ResponseHelper::error($bankTransferVoucher['message'],400);
    }

    public function store(Request $request)
    {
        $bankTransferVoucher = $this->bankTransferVoucherRepository->create($request->all());
        if($bankTransferVoucher['success'] == true){
            return ResponseHelper::success($bankTransferVoucher,201);
        }

        return ResponseHelper::error($bankTransferVoucher['message'],400);
    }

    public function update(Request $request, $id)
    {
        $bankTransferVoucher = $this->bankTransferVoucherRepository->update($id, $request->all());
        if($bankTransferVoucher['success'] == true){
            return ResponseHelper::success($bankTransferVoucher,201);
        }

        return ResponseHelper::error($bankTransferVoucher['message'],400);
    }

    public function destroy($id)
    {
        $this->bankTransferVoucherRepository->delete($id);
        return ResponseHelper::success(null);
    }

    
    public function postBankTransferVoucher($id)
    {
        $reponse = $this->bankTransferVoucherRepository->postBankTransferVoucher($id);
        if($reponse['success'] == true){
            return ResponseHelper::success($reponse['bankTransfer'],200);
        }

        return ResponseHelper::error($reponse['message'],400);
    }
    public function getBankTransferVouchers(){
        $bankTransferVouchers = $this->bankTransferVoucherRepository->getBankTransferVouchers();
        if($bankTransferVouchers['success'] == true){
            return ResponseHelper::success($bankTransferVouchers['data'],200);
        }
        return ResponseHelper::error($bankTransferVouchers['message'],400);
    }
}
