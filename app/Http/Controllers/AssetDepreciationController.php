<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\AssetDepreciationRepositoryInterface;
use Illuminate\Http\Request;

class AssetDepreciationController extends Controller
{
    protected $assetAccumulatedDepreciationRepository;

    public function __construct(AssetDepreciationRepositoryInterface $assetAccumulatedDepreciationRepository)
    {
        $this->assetAccumulatedDepreciationRepository = $assetAccumulatedDepreciationRepository;
    }

    public function index()
    {
        $assetAccumulatedDepreciations = $this->assetAccumulatedDepreciationRepository->all();
        return ResponseHelper::success($assetAccumulatedDepreciations);
    }

    public function show($id)
    {
        $assetAccumulatedDepreciation = $this->assetAccumulatedDepreciationRepository->find($id);
        return ResponseHelper::success($assetAccumulatedDepreciation);
    }

    public function store(Request $request)
    {
        $response = $this->assetAccumulatedDepreciationRepository->create($request->all());
        if(!$response['success']) {
            return ResponseHelper::error($response['message'], 400);
        }

        return ResponseHelper::success($response['data'],201);
    }

    public function update(Request $request, $id)
    {
        $assetAccumulatedDepreciation = $this->assetAccumulatedDepreciationRepository->update($id, $request->all());
        return ResponseHelper::success($assetAccumulatedDepreciation);
    }

    public function destroy($id)
    {
        $this->assetAccumulatedDepreciationRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function calculateDepreciation()
    {
        $assets = $this->assetAccumulatedDepreciationRepository->calculateDepreciation();
        return ResponseHelper::success($assets);
    }
}
