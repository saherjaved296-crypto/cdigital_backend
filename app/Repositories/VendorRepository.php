<?php

namespace App\Repositories;

use App\Models\CustomerAndVendor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomerVendorContactPerson;
use App\Repositories\Interfaces\VendorRepositoryInterface;

class VendorRepository implements VendorRepositoryInterface
{
    protected $model;

    public function __construct(CustomerAndVendor $model)
    {
        $this->model = $model;
    }

   public function all()
{
    $perPage = request('itemsPerPage', 10);
    $search = request('search');

    $query = $this->model::query()
        ->where('type', 'VENDOR')
        ->select('id', 'name', 'email', 'ntn_number', 'phone_number', 'country_id', 'city_id')
        ->with(['country:id,name', 'city:id,name'])
        ->latest();

    // ✅ SAFE SEARCH (optimized)
    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('phone_number', 'LIKE', "%{$search}%")
              ->orWhere('ntn_number', 'LIKE', "%{$search}%");
        });
    }

    return $query->paginate($perPage)->appends(request()->query());
}

    public function find($id)
    {
        return $this->model->with('chartOfAccount')->findOrFail($id);
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();
           $vendor = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'name' => $data['name'],
                'chart_of_account_id' => $data['chart_of_account_id'],
                'email' => $data['email'],
                'phone_number' => $data['phone_number'],
                'ntn_number' => $data['ntn_number'],
                'address' => $data['address'],
                'country_id' => $data['country_id'],
                'city_id' => $data['city_id'],
                'type' => 'VENDOR',
                'created_by_id' => Auth::id(),
            ]);

            $contactPersons = [];
            if (isset($data['contact_persons'])) {
                foreach ($data['contact_persons'] as $contactPerson) {
                    $contactPersons[] = [
                        'customer_vendor_id' => $vendor->id,
                        'name' => $contactPerson['name'],
                        'email' => $contactPerson['email'],
                        'phone_number' => $contactPerson['phone_number'],
                        'designation' => $contactPerson['designation'],
                        'created_by_id' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                CustomerVendorContactPerson::insert($contactPersons);
            }
            DB::commit();
            return $vendor;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
         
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
        // $model->contacts()->delete();
        return $model;
    }
}
