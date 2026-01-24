<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\VendorDebitNoteRepositoryInterface;
use Illuminate\Http\Request;

class VendorDebitNoteController extends Controller
{
    protected $vendorDebitNoteRepository;

    public function __construct(VendorDebitNoteRepositoryInterface $vendorDebitNoteRepository)
    {
        $this->vendorDebitNoteRepository = $vendorDebitNoteRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');

        $vendorDebitNotes = $this->vendorDebitNoteRepository->all($itemsPerPage, $search);

        return ResponseHelper::success($vendorDebitNotes);
    }

    public function show($id)
    {
        $vendorDebitNote = $this->vendorDebitNoteRepository->find($id);
        if ($vendorDebitNote['success'] == true) {
            return ResponseHelper::success($vendorDebitNote['data'], 200);
        }

        return ResponseHelper::error($vendorDebitNote['message'], 400);
    }

    public function store(Request $request)
    {
        $vendorDebitNote = $this->vendorDebitNoteRepository->create($request->all());

        return ResponseHelper::success($vendorDebitNote, 201);
    }

    public function update(Request $request, $id)
    {
        $vendorDebitNote = $this->vendorDebitNoteRepository->update($id, $request->all());

        // Check if the repository returned a response object (with status code)
        if ($vendorDebitNote instanceof \Illuminate\Http\JsonResponse) {
            return $vendorDebitNote;
        }

        // Otherwise, return success response
        return ResponseHelper::success($vendorDebitNote);
    }

    public function destroy($id)
    {
        $this->vendorDebitNoteRepository->delete($id);

        return ResponseHelper::success(null);
    }

    public function postVendorDebitNote($id)
    {
        $response = $this->vendorDebitNoteRepository->postVendorDebitNote($id);
        if ($response['success'] == true) {
            return ResponseHelper::success($response['vendorDebitNote'], 200);
        }

        return ResponseHelper::error($response['message'], 400);
    }

    public function unpostVendorDebitNote($id)
    {
        $response = $this->vendorDebitNoteRepository->unpostVendorDebitNote($id);
        if ($response['success'] == true) {
            return ResponseHelper::success($response['vendorDebitNote'], 200);
        }

        return ResponseHelper::error($response['message'], 400);
    }

    public function getVendorDebitNotes()
    {
        $vendorDebitNotes = $this->vendorDebitNoteRepository->getVendorDebitNotes();

        return ResponseHelper::success($vendorDebitNotes);
    }
}
