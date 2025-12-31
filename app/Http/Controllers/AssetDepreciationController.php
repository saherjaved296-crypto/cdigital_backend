<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\AssetDepreciation;
use App\Repositories\Interfaces\AssetDepreciationRepositoryInterface;
use Illuminate\Http\Request;

class AssetDepreciationController extends Controller
{
    protected $assetDepreciationRepository;

    public function __construct(AssetDepreciationRepositoryInterface $assetDepreciationRepository)
    {
        $this->assetDepreciationRepository = $assetDepreciationRepository;
    }

    public function index()
    {
        $assetAccumulatedDepreciations = $this->assetDepreciationRepository->all();

        return ResponseHelper::success($assetAccumulatedDepreciations);
    }

    public function show($id)
    {
        $assetAccumulatedDepreciation = $this->assetDepreciationRepository->find($id);

        return ResponseHelper::success($assetAccumulatedDepreciation);
    }

    public function store(Request $request)
    {
        $response = $this->assetDepreciationRepository->create($request->all());
        if (! $response['success']) {
            return ResponseHelper::error($response['message'], 400);
        }

        return ResponseHelper::success($response['data'], 201);
    }

    public function update(Request $request, $id)
    {
        $assetAccumulatedDepreciation = $this->assetDepreciationRepository->update($id, $request->all());

        return ResponseHelper::success($assetAccumulatedDepreciation);
    }

    public function postAssetDepreciation($id)
    {
        $response = $this->assetDepreciationRepository->post($id);

        if (! $response['success']) {
            return ResponseHelper::error($response['message'], 400);
        }

        return ResponseHelper::success($response['data'], 201);
    }

    public function unpostAssetDepreciation($id)
    {
        $response = $this->assetDepreciationRepository->unpost($id);

        if (! $response['success']) {
            return ResponseHelper::error($response['message'], 400);
        }

        return ResponseHelper::success($response['data'], 201);
    }

    public function destroy($id)
    {
        $this->assetDepreciationRepository->delete($id);

        return ResponseHelper::success(null);
    }

    public function calculateDepreciation()
    {
        $assets = $this->assetDepreciationRepository->calculateDepreciation();

        return ResponseHelper::success($assets);
    }

    public function getFYs()
    {
        $response = $this->assetDepreciationRepository->getFYs();

        return ResponseHelper::success($response['data'], 201);
    }

    public function getOtherAssetAccounts()
    {
        $response = $this->assetDepreciationRepository->getOtherAssetAccounts();

        return ResponseHelper::success($response['data'], 201);
    }

    public function getDepreciationScheduleReport()
    {
        $response = $this->assetDepreciationRepository->getDepreciationScheduleReport();

        return ResponseHelper::success($response['data'], 201);
    }

    public function getDepreciationOptions()
    {
        return AssetDepreciation::get()->map(function ($item) {
            return [
                'title' => "{$item->code} | {$item->financial_year} | {$item->asset_type}",
                'value' => $item->id,
            ];
        });
    }
}
