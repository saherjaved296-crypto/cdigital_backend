<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\RequisitionTypeRepositoryInterface;
use Illuminate\Http\Request;

class RequisitionTypeController extends Controller
{
    protected $requisitionTypeRepository;

    public function __construct(RequisitionTypeRepositoryInterface $requisitionTypeRepository)
    {
        $this->requisitionTypeRepository = $requisitionTypeRepository;
    }

    public function index()
    {
        $requisitionTypes = $this->requisitionTypeRepository->all();
        return ResponseHelper::success($requisitionTypes);
    }

    public function show($id)
    {
        $requisitionType = $this->requisitionTypeRepository->find($id);
        return ResponseHelper::success($requisitionType);
    }

    public function store(Request $request)
    {
        $requisitionType = $this->requisitionTypeRepository->create($request->all());
        return ResponseHelper::success($requisitionType,201);
    }

    public function update(Request $request, $id)
    {
        $requisitionType = $this->requisitionTypeRepository->update($id, $request->all());
        return ResponseHelper::success($requisitionType);
    }

    public function destroy($id)
    {
        $this->requisitionTypeRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
