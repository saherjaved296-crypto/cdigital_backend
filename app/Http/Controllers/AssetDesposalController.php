<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\AssetDesposalRepositoryInterface;
use Illuminate\Http\Request;

class AssetDesposalController extends Controller
{
    protected $assetDesposalRepository;

    public function __construct(AssetDesposalRepositoryInterface $assetDesposalRepository)
    {
        $this->assetDesposalRepository = $assetDesposalRepository;
    }

    public function index()
    {
        $assetDesposals = $this->assetDesposalRepository->all();

        return ResponseHelper::success($assetDesposals);
    }

    public function show($id)
    {
        $response = $this->assetDesposalRepository->find($id);
        if ($response['success'] !== true) {
            return ResponseHelper::error($response['message'], 404);
        }

        return ResponseHelper::success($response['data'], 200);
    }

    public function store(Request $request)
    {
        $response = $this->assetDesposalRepository->create($request->all());
        if ($response['success'] !== true) {
            return ResponseHelper::error($response['message'], 404);
        }

        return ResponseHelper::success($response['data'], 201);
    }

    public function update(Request $request, $id)
    {
        $response = $this->assetDesposalRepository->update($id, $request->all());
        if ($response['success'] !== true) {
            return ResponseHelper::error($response['message'], 404);
        }

        return ResponseHelper::success($response['data'], 201);
    }

    public function destroy($id)
    {
        $this->assetDesposalRepository->delete($id);

        return ResponseHelper::success(null);
    }

    public function postAssetDesposal($assetDesposalId)
    {
        $reponse = $this->assetDesposalRepository->postAssetDesposal($assetDesposalId);
        if ($reponse['success'] == true) {
            return ResponseHelper::success($reponse['assetDisposal'], 200, $reponse['message']);
        }

        return ResponseHelper::error($reponse['message'], 500);
    }

    public function unpostAssetDisposal($assetDisposalId)
    {
        $reponse = $this->assetDesposalRepository->unpostAssetDisposal($assetDisposalId);
        if ($reponse['success'] == true) {
            return ResponseHelper::success($reponse['assetDisposal'], 200, $reponse['message']);
        }

        return ResponseHelper::error($reponse['message'], 500);
    }

    public function getNexDisposalCode()
    {
        return generateCode('asset_desposals', 'ADV');
    }
}
