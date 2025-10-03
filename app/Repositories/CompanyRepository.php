<?php

namespace App\Repositories;

use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\PurchaseRequisitionItem;
use App\Repositories\Interfaces\CompanyRepositoryInterface;

class CompanyRepository implements CompanyRepositoryInterface
{
    protected $model;

    public function __construct(Company $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        return $this->model
        ->when($search, function ($query) use ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        })
        ->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with('image')->findOrFail($id);
    }


    public function create(array $data)
    {
        DB::beginTransaction();
        
        try {
            // Create Company
            $company = $this->model->create([
                'name' => $data['name'],
                'legal_name' => $data['legal_name'] ?? null,
                'code' => $data['code'] ?? null,
                'address' => $data['address'] ?? null,
                'phone' => $data['phone'] ?? null,
                'email' => $data['email'] ?? null,
                'status' => $data['status'] ?? null,
                'description' => $data['description'] ?? null,
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $company->global_setting()->create([
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (isset($data['logo']) && !empty($data['logo'])) {
                $image = $data['logo']->store('company/company_logos', 'public');
                $path = request()->getSchemeAndHttpHost() . '/storage/' . $image;
                $company->image()->create([
                    'name' => $image,
                    'url' => $path,
                ]);
            }

            taxCreation($company->id);

            DB::commit();
            return $company;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        DB::beginTransaction();
        // dd($data);
        try {
            // Create Company
            $company = $model->update([
                'name' => $data['name'],
                'legal_name' => $data['legal_name'],
                'code' => $data['code'],
                'address' => $data['address'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'description' => $data['description'],
                'updated_by_id' => Auth::id(),
                'updated_at' => now(),
            ]);
            if (isset($data['logo']) && !empty($data['logo'])) {
                $image = $data['logo']->store('company/company_logos', 'public');
                $path = request()->getSchemeAndHttpHost() . '/storage/' . $image;
                $model->image()->update([
                    'name' => $image,
                    'url' => $path,
                ]);
            }

            DB::commit();
            return $company;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
        // $model->update($data);
        // return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }

    public function getCompanies()
    {
        return $this->model->all();
    }
}
