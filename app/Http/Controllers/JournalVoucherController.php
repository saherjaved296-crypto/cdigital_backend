<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\JournalVoucherRepositoryInterface;
use Illuminate\Http\Request;

class JournalVoucherController extends Controller
{
    protected $journalVoucherRepository;

    public function __construct(JournalVoucherRepositoryInterface $journalVoucherRepository)
    {
        $this->journalVoucherRepository = $journalVoucherRepository;
    }

    public function index($type, Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $journalVouchers = $this->journalVoucherRepository->all($type, $itemsPerPage, $search);
        return ResponseHelper::success($journalVouchers);
    }

    public function show($type,$id)
    {
        $journalVoucher = $this->journalVoucherRepository->find($type,$id);
       
        if($journalVoucher['success'] == true){
            return ResponseHelper::success($journalVoucher['data'],200);
        }
        return ResponseHelper::error($journalVoucher['message'],400);
    }

    public function store($type,Request $request)
    {
        $journalVoucher = $this->journalVoucherRepository->create($type,$request->all());
        if($journalVoucher['success'] == true){
            return ResponseHelper::success($journalVoucher,201);
        }

        return ResponseHelper::error($journalVoucher['message'],400);
        
    }

    public function update($type,Request $request, $id)
    {
        $journalVoucher = $this->journalVoucherRepository->update($type,$id, $request->all());
        if($journalVoucher['success'] == true){
            return ResponseHelper::success($journalVoucher,201);
        }

        return ResponseHelper::error($journalVoucher['message'],400);
    }

    public function destroy($type,$id)
    {
        $this->journalVoucherRepository->delete($type,$id);
        return ResponseHelper::success(null);
    }

    public function postJournalVoucher($type,$id,Request $request)
    {
        $journalVoucher = $this->journalVoucherRepository->postjournalVoucher($type,$id,$request->all());
        if($journalVoucher['success'] == true){
            return ResponseHelper::success($journalVoucher,201);
        }

        return ResponseHelper::error($journalVoucher['message'],400);
    }
    public function getJournalVouchers(){
        $journalVouchers = $this->journalVoucherRepository->getJournalVouchers();
        if($journalVouchers['success'] == true){
            return ResponseHelper::success($journalVouchers['data'],200);
        }
        return ResponseHelper::error($journalVouchers['message'],400);
    }
}
