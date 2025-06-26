<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    protected $model;

    public function __construct(Category $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '',$type=null)
    {
        return $this->model
        // ->CompanyFilter()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->when($type === 'category', function ($query) {
                $query->whereNull('parent_id');
            })
            ->when($type === 'sub_category', function ($query) {
                $query->whereNotNull('parent_id');
            })
            ->with('parent')->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        // return $data;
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
        DB::beginTransaction(); 

        try {
            $model = $this->model->findOrFail($id);

            if ($model->parent_id === null) {
                $this->model->where('parent_id', $id)->delete();
            }

            // Delete the main category
            $model->delete();

            DB::commit();
            return response()->json(['message' => 'Category and its Sub Categories deleted successfully']);
        } catch (\Exception $e) {
            DB::rollBack(); 
            return response()->json(['error' => 'Failed to delete category'], 500);
        }
    }
}
