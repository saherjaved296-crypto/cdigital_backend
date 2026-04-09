<?php

namespace App\Repositories;

use App\Models\Taxrule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\TaxruleRepositoryInterface;

class TaxruleRepository implements TaxruleRepositoryInterface
{
    protected $model;

    public function __construct(Taxrule $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        // return ($search);
        $status =  request()->get('status', '');
        return $this->model
            ->CompanyFilter()
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();

            $taxRule = $this->model->create([
                'company_id'           => Auth::user()->company_id,
                'name'             => $data['name'],
                'min_amount'       => $data['min_amount'],
                'max_amount'       => $data['max_amount'],
                'percentage'       => $data['percentage'],
                'fixed_amount'     => $data['fixed_amount'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            DB::commit();

            return $taxRule;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $taxRule = $this->model->findOrFail($id);

        try {
            DB::beginTransaction();

            $taxRule->update([
                'name'             => $data['name'],
                'min_amount'       => $data['min_amount'],
                'max_amount'       => $data['max_amount'],
                'percentage'       => $data['percentage'],
                'fixed_amount'     => $data['fixed_amount'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            DB::commit();

            return $taxRule;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }


    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }

    public function getTaxRules()
    {
        return $this->model->all();
    }
}
