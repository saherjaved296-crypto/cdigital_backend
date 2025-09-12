<?php

namespace App\Repositories;

use App\Models\AccountCategory;
use App\Repositories\Interfaces\AccountCategoryRepositoryInterface;

class AccountCategoryRepository implements AccountCategoryRepositoryInterface
{
    protected $model;

    public function __construct(AccountCategory $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        return $this->model->CompanyFilter()
            ->with('chartOfAccount')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create([
            'company_id' => auth()->user()->company_id,
            'name' => $data['name'],
            'code' => $data['code'],
            'description' => $data['description'],
            'created_by_id' => auth()->user()->id,
        ]);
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

    public function getAccountCategories()
    {
        return $this->model->CompanyFilter()->when(request()->has('with_out_linkage'), function ($query) {
            if (request()->boolean('with_out_linkage')) {
                $query->whereDoesntHave('chartOfAccount');
            }
        })->when(request()->has('with_account_id'), function ($query) {
            $query->orWhereHas('chartOfAccount', function ($Query) {
                $Query->where('id', request()->input('with_account_id'));
            });
        })->get();
    }
}
