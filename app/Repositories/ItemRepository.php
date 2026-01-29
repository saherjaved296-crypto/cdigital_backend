<?php

namespace App\Repositories;

use App\Models\Item;
use App\Repositories\Interfaces\ItemRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class ItemRepository implements ItemRepositoryInterface
{
    protected $model;

    public function __construct(Item $model)
    {
        $this->model = $model;
    }

    public function all($data)
    {
        $itemsPerPage = $data['itemsPerPage'] ?? 10;
        $search = $data['search'] ?? '';

        return $this->model
        // ->CompanyFilter()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
                $query->orWhereHas('parentcategory', function ($subQuery) use ($search) {
                    $subQuery->where('name', 'LIKE', "%{$search}%");
                });
                $query->orWhereHas('subcategory', function ($subQuery) use ($search) {
                    $subQuery->where('name', 'LIKE', "%{$search}%");
                });
                $query->orWhere('nature', 'LIKE', "%{$search}%");
            })
            ->with([
                'unit',
                'parentcategory',
                'subcategory',
            ])->latest()->paginate($itemsPerPage);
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
        // return $data;
        $model = $this->model->findOrFail($id);
        $model->update([
            'name' => $data['name'],
            'code' => $data['code'] ?? null,
            'unit_id' => $data['unit_id'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'sub_category_id' => $data['sub_category_id'] ?? null,
            'status' => $data['status'] ?? null,
            'description' => $data['description'] ?? null,
            'nature' => $data['nature'],
            'condition' => $data['condition'],
            'updated_by_id' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();

        return $model;
    }
}
