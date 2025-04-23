<?php

namespace App\Repositories;

use App\Models\CustomerAndVendor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomerVendorContactPerson;
use App\Repositories\Interfaces\CustomerAndVendorRepositoryInterface;

class CustomerAndVendorRepository implements CustomerAndVendorRepositoryInterface
{
    protected $model;

    public function __construct(CustomerAndVendor $model)
    {
        $this->model = $model;
    }

    public function all($type)
    {
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }

        $customerVendors =  $this->model::CompanyFilter()->with('country','city','chartOfAccount')->where('type',$type)->filter(request(['search']))->paginate($row)->appends(request()->query());
       
        return $customerVendors;
    }

    public function find($type,$id)
    {
        return $this->model->with(['contactPersons','chartOfAccount'])->findOrFail($id);
    }

    public function create($type,array $data)
    {
         // check that company has record or not
         $exists = $this->model->where([
             'company_id'=> Auth::user()->company_id,
             'name'=>$data['name']
         ]
            )->exists();
        if ($exists) {
            return [
                'success' => false,
                'message' => "This name already exists."
            ];
        }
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
                'management_notes' => $data['management_notes'],
                'country_id' => $data['country_id'],
                'city_id' => $data['city_id'],
                'type' => $type,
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
            return [
                'success' => true,
                'vendor' => $vendor
            ];
            // return $vendor;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
         
    }
    public function update($type,$id, array $data)
    {
        $model = $this->model->findOrFail($id);
        // $model->update($data);
        // return $model;

        try {
            DB::beginTransaction();
           $vendor = $model->update([
                'name' => $data['name'],
                'email' => $data['email'],
                'chart_of_account_id' => $data['chart_of_account_id'],
                'phone_number' => $data['phone_number'],
                'ntn_number' => $data['ntn_number'],
                'address' => $data['address'],
                'management_notes' => $data['management_notes'],
                'country_id' => $data['country_id'],
                'city_id' => $data['city_id'],
                'type' => $type,
                'created_by_id' => Auth::id(),
            ]);

            $contactPersons = [];
            if (isset($data['contact_persons'])) {
                
                CustomerVendorContactPerson::where('customer_vendor_id', $id)->delete();

                foreach ($data['contact_persons'] as $contactPerson) {
                    $contactPersons[] = [
                        'customer_vendor_id' => $id,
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

    public function delete($type,$id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        // $model->contacts()->delete();
        return $model;
    }

    public function getCustomerVendor($type=null)
    {
        // return request()->all();
        $customerVendor = $this->model
        ->when($type,function($query)use($type){
            $query->where('type',$type);
        })->when(request()->has('with_out_linkage'),function($query){
            if(request()->boolean('with_out_linkage')){
                $query->whereNull('chart_of_account_id');
            }
        })
        ->when(request()->has('with_account_id'),function($query) {
            $query->orWhere('chart_of_account_id', request()->string('with_account_id'));
        })->get();
        
        return $customerVendor;
    } 
}
