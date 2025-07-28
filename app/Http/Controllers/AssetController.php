<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\AssetRepositoryInterface;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    protected $assetRepository;

    public function __construct(AssetRepositoryInterface $assetRepository)
    {
        $this->assetRepository = $assetRepository;
    }

    public function index()
    {
        $assets = $this->assetRepository->all();
        return ResponseHelper::success($assets);
    }

    public function show($id)
    {
        $asset = $this->assetRepository->find($id);
        return ResponseHelper::success($asset);
    }

    public function store(Request $request)
    {
        $asset = $this->assetRepository->create($request->all());
        return ResponseHelper::success($asset,201);
    }

    public function update(Request $request, $id)
    {
        $asset = $this->assetRepository->update($id, $request->all());
        return ResponseHelper::success($asset);
    }

    public function destroy($id)
    {
        $this->assetRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getAssets()
    {
        $assets = $this->assetRepository->getAssets();
        return ResponseHelper::success($assets);
    }

    public function approveAsset($id)
    {
        $reponse = $this->assetRepository->approveAsset($id);
        if($reponse['success'] == true){
            return ResponseHelper::success($reponse['asset'],200);
        }

        return ResponseHelper::error($reponse['message'],400);
    }


    
}
