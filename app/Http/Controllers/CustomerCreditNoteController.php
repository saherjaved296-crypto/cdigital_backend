<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\CustomerCreditNoteRepositoryInterface;
use Illuminate\Http\Request;

class CustomerCreditNoteController extends Controller
{
    protected $customerCreditNoteRepository;

    public function __construct(CustomerCreditNoteRepositoryInterface $customerCreditNoteRepository)
    {
        $this->customerCreditNoteRepository = $customerCreditNoteRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $customerCreditNotes = $this->customerCreditNoteRepository->all($itemsPerPage,$search);
        return ResponseHelper::success($customerCreditNotes);
    }

    public function show($id)
    {
        $customerCreditNote = $this->customerCreditNoteRepository->find($id);
       
        if($customerCreditNote['success'] == true){
            return ResponseHelper::success($customerCreditNote['data'],200);
        }
        return ResponseHelper::error($customerCreditNote['message'],400);
    }

    public function store(Request $request)
    {
        $customerCreditNote = $this->customerCreditNoteRepository->create($request->all());
        if($customerCreditNote['success'] == true){
            return ResponseHelper::success($customerCreditNote,201);
        }

        return ResponseHelper::error($customerCreditNote['message'],400);
    }

    public function update(Request $request, $id)
    {
        $customerCreditNote = $this->customerCreditNoteRepository->update($id, $request->all());
        if($customerCreditNote['success'] == true){
            return ResponseHelper::success($customerCreditNote,201);
        }

        return ResponseHelper::error($customerCreditNote['message'],400);
    }

    public function destroy($id)
    {
        $this->customerCreditNoteRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function postCustomerCreditNote($id,Request $request)
    {
        $customerCreditNote = $this->customerCreditNoteRepository->postCustomerCreditNote($id,$request->all());
        if($customerCreditNote['success'] == true){
            return ResponseHelper::success($customerCreditNote,201);
        }

        return ResponseHelper::error($customerCreditNote['message'],400);
    }

    public function getCreditNotes($customer_id=null){
        $response = $this->customerCreditNoteRepository->getCreditNotes($customer_id);
        if($response['success'] == true){
            return ResponseHelper::success($response['creditNotes'],200);
        }
        return ResponseHelper::error($response ['message'],400);
    }
}
