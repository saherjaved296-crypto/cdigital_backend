<?php

namespace App\Repositories\Interfaces;

interface AssetRepositoryInterface
{
    public function all();

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function approveAsset($id);

    public function getAssets();

    public function getClassWiseAssets();

    public function getAccountWiseAssets();

    public function getAssetsOnCombinedCriteria();

    public function getVehicleAssetsAging();

    public function getDisposedAssets();
}
