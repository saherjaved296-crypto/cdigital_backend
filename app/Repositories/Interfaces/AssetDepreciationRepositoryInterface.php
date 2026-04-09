<?php

namespace App\Repositories\Interfaces;

interface AssetDepreciationRepositoryInterface
{
    public function all();

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);
    public function postAssetDepreciation($id);
    public function delete($id);

    public function calculateDepreciation();

    public function post($id);

    public function unpost($id);

    public function getFYs();

    public function getOtherAssetAccounts();

    public function getDepreciationScheduleReport();
}
