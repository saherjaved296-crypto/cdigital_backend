<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use App\Models\Projects;
use App\Models\Site;
use App\Repositories\Interfaces\PurchaseRequisitionRepositoryInterface;

class PurchaseRequisitionController extends Controller
{
    protected $purchaseRequisitionRepository;

    public function __construct(PurchaseRequisitionRepositoryInterface $purchaseRequisitionRepository)
    {
        $this->purchaseRequisitionRepository = $purchaseRequisitionRepository;
    }
    public function approve($id){
        $purchaseRequisition = $this->purchaseRequisitionRepository->approve($id);
        return ResponseHelper::success($purchaseRequisition, 200);
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');

        $purchaseRequisitions = $this->purchaseRequisitionRepository->all($itemsPerPage, $search);
        return ResponseHelper::success($purchaseRequisitions);
    }

    public function show($id)
    {
        $purchaseRequisition = $this->purchaseRequisitionRepository->find($id);
        
        if($purchaseRequisition['success'] == true){
            return ResponseHelper::success($purchaseRequisition['data'],200);
        }
        return ResponseHelper::error($purchaseRequisition['message'],400);
    }

    public function store(Request $request)
    {
        $reponse = $this->purchaseRequisitionRepository->create($request->all());

        if($reponse['success'] == true){
            return ResponseHelper::success($reponse['purchaseRequisition'],201);
        }

        return ResponseHelper::error($reponse['message'],400);
    }

    public function update(Request $request, $id)
    {
        $reponse = $this->purchaseRequisitionRepository->update($id,$request->all());

        if($reponse['success'] == true){
            return ResponseHelper::success($reponse['purchaseRequisition'],200);
        }

        return ResponseHelper::error($reponse['message'],400);
    }

    public function destroy($id)
    {
        $this->purchaseRequisitionRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getProjects()
    {
        $projects = Projects::select('id', 'name')->get();
        return response()->json($projects);
    }

    public function getSites($id)
    {
        $sites = Site::where('project_id', $id)->select('id', 'name')->get();
        return response()->json($sites);
    }

    public function getRequisitions()
    {
        $purchaseRequisition = $this->purchaseRequisitionRepository->getRequisitions();
        return ResponseHelper::success($purchaseRequisition);
    }

}
