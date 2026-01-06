<?php

namespace App\Repositories\Interfaces;

interface AssetDesposalRepositoryInterface
{
    public function all();

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function postAssetDesposal($assetDesposalId);

    public function unpostAssetDisposal($assetDisposalId);
}
