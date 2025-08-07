<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\Demography;
use App\Repositories\Interfaces\DemographyRepositoryInterface;
use Illuminate\Http\Request;

class DemographyController extends Controller
{
    protected $demographyRepository;

    public function __construct(DemographyRepositoryInterface $demographyRepository)
    {
        $this->demographyRepository = $demographyRepository;
    }

    public function index($type, Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');

        $demographies = $this->demographyRepository->all($type, $itemsPerPage, $search);

        return ResponseHelper::success($demographies);
    }

    public function show($type, $id)
    {
        $demography = $this->demographyRepository->find($type, $id);

        if ($demography['success'] === true) {
            return ResponseHelper::success($demography['data'], 200);
        }

        return ResponseHelper::error($demography['message'], 400);
    }
    public function getType($type, $id=null)
    {
        $demography = $this->demographyRepository->getType($type, $id);

        // if ($demography['success'] === true) {
        //     return ResponseHelper::success($demography['data'], 200);
        // }

        return ResponseHelper::success($demography, 200);
    }

    public function store($type, Request $request)
    {
        $demography = $this->demographyRepository->create($type, $request->all());

        if ($demography['success'] === true) {
            return ResponseHelper::success($demography, 201);
        }

        return ResponseHelper::error($demography['message'], 400);
    }

    public function update($type, Request $request, $id)
    {
        $demography = $this->demographyRepository->update($type, $id, $request->all());
        return ResponseHelper::success($demography);
    }

    public function destroy($type, $id)
    {
        $this->demographyRepository->delete($type, $id);
        return ResponseHelper::success(null);
    }

    public function getDemographies()
    {
        $companies = Demography::select('id', 'name', 'type')->get();
        return response()->json($companies);
    }
}
