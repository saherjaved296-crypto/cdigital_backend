<?php

namespace App\Repositories;

use App\Models\Asset;
use App\Models\AssetDepreciation;
use App\Repositories\Interfaces\AssetDepreciationRepositoryInterface;

class AssetDepreciationRepository implements AssetDepreciationRepositoryInterface
{
    protected $model;

    public function __construct(AssetDepreciation $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->all();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $model->update($data);
        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
    public function calculateDepreciation(){
        // return [];
        $assets = Asset::CompanyFilter()->doesntHave('desposal')
                ->where('asset_type',request('asset_type'))
                ->get();

            return $assets;
    }
}
