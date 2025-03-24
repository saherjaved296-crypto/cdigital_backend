<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\DemographyRepositoryInterface;
use Illuminate\Http\Request;

class DemographyController extends Controller
{
    protected $demographyRepository;

    public function __construct(DemographyRepositoryInterface $demographyRepository)
    {
        $this->demographyRepository = $demographyRepository;
    }

    public function index()
    {
        $demographys = $this->demographyRepository->all();
        return ResponseHelper::success($demographys);
    }

    public function getType($type,$id=null){
        $types = $this->demographyRepository->getType(type: $type, id:$id);
        return ResponseHelper::success($types);
    }

    public function show($id)
    {
        $demography = $this->demographyRepository->find($id);
        return ResponseHelper::success($demography);
    }

    public function store(Request $request)
    {
        $demography = $this->demographyRepository->create($request->all());
        return ResponseHelper::success($demography,201);
    }

    public function update(Request $request, $id)
    {
        $demography = $this->demographyRepository->update($id, $request->all());
        return ResponseHelper::success($demography);
    }

    public function destroy($id)
    {
        $this->demographyRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
