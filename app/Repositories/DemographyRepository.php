<?php

namespace App\Repositories;

use App\Models\Demography;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\DemographyRepositoryInterface;

class DemographyRepository implements DemographyRepositoryInterface
{
    protected $model;

    public function __construct(Demography $model)
    {
        $this->model = $model;
    }

    public function all($type, $itemsPerPage, $search)
    {
        $status =  request()->get('status', '');
        return $this->model
            ->where('type', $type)
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })->latest()->paginate($itemsPerPage);
    }

    public function getType($type, $id = null)
    {
        // return $type;
        if (!empty($id)) {
            return $this->model->where([
                'type' => $type,
                'parent_id' => $id,
            ])->get();
        }
        return $this->model->where('type', $type)->get();
    }

    public function find($type, $id)
    {
        $journalVoucher = $this->model->where('type', $type)->findOrFail($id);
        if (!$journalVoucher) {
            return [
                'success' => false,
                'message' => 'Demography not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $journalVoucher
        ];
    }

    // public function find($id)
    // {
    //     return $this->model->findOrFail($id);
    // }

    public function create($type, array $data)
    {
        try {
            DB::beginTransaction();

            $Demography = $this->model->create([
                'name' => $data['name'],
                'type' => $data['type'],
                'parent_id' => $data['parent_id'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);


            DB::commit();
            return [
                'success' => true,
                'Demography' => $Demography
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($type, $id, array $data)
    {
        $Demography = $this->model->findOrFail($id);

        try {
            DB::beginTransaction();

            $Demography->update([
                'name' => $data['name'],
                'type' => $data['type'],
                'parent_id' => $data['parent_id'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);


            DB::commit();
            return [
                'success' => true,
                'Demography' => $Demography
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete($type, $id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
