<?php

namespace App\Repositories;

use App\Models\CustomerAndVendor;
use Illuminate\Support\Facades\DB;
use App\Models\Tax;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomerVendorContactPerson;
use App\Models\CustomerVendorTax;
use App\Models\CustomerVendorTaxType;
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

        $customerVendors =  $this->model::CompanyFilter()->with('country','city','chartOfAccount')->where('type',$type)->filter(request(['search']))->latest()->paginate($row)->appends(request()->query());
       
        return $customerVendors;
    }

    public function getTaxes(){
         return Tax::CompanyFilter()->where('is_withholding',0)->
            when(request()->has('with_w_h'),function($request){
                if(request()->boolean('with_w_h')){
                    $request->orWhere('is_withholding',1);
                }
            })->get();
    }
    public function find($type,$id)
    {
        return $this->model->with(['contactPersons','applicable_taxes.tax_type','company'])->findOrFail($id);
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
           $record = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone_number' => $data['phone_number'],
                'ntn_number' => $data['ntn_number'],
                // 'pst_number' => $data['pst_no'],
                'client_type_id' => $data['client_type_id'],
                'govt_department_id' => $data['department_id'],
                'private_institute_name'=>$data['private_institute_name'],
                'address' => $data['address'],
                'management_notes' => $data['management_notes'],
                'country_id' => $data['country_id'],
                'city_id' => $data['city_id'],
                'type' => $type,
                'created_by_id' => Auth::id(),
            ]);

              //         applicable_tax:null,
          
             // Prepare Purchase Voucher Items for Bulk Insert
             $taxes = [];

             if (!empty($data['applicable_taxes'])) {
                 foreach ($data['applicable_taxes'] as $tax) {
                     $taxes[] = [
                         'customer_vendor_id' =>  $record->id,
                         'tax_type_id' => $tax['tax_type_id'],
                         'tax_number'   => $tax['tax_number'],
                         'created_by_id'=> Auth::id(),
                         'updated_by_id'=> Auth::id(),
                         'created_at' => now(),
                         'updated_at' => now(),
                     ];
                 }
 
                 CustomerVendorTaxType::insert($taxes);
             }
            $contactPersons = [];
            if (isset($data['contact_persons'])) {
                foreach ($data['contact_persons'] as $contactPerson) {
                    $contactPersons[] = [
                        'customer_vendor_id' => $record->id,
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
                'vendor' => $record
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
        try {
            DB::beginTransaction();

            $record = $model->update([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone_number' => $data['phone_number'],
                'ntn_number' => $data['ntn_number'],
                // 'pst_number' => $data['pst_no'],
                'client_type_id' => $data['client_type_id'],
                'govt_department_id' => $data['govt_department_id'],
                'private_institute_name'=>$data['private_institute_name'],
                'address' => $data['address'],
                'management_notes' => $data['management_notes'],
                'country_id' => $data['country_id'],
                'city_id' => $data['city_id'],
                'type' => $type,
                'updated_by_id' => Auth::id(),
            ]);
          

            
             // Prepare Purchase Voucher Items for Bulk Insert
             $taxes = [];

             if (!empty($data['applicable_taxes'])) {
                 CustomerVendorTaxType::where('customer_vendor_id', $id)->delete();
                 foreach ($data['applicable_taxes'] as $tax) {
                     $taxes[] = [
                         'customer_vendor_id' =>  $id,
                         'tax_type_id' => $tax['tax_type_id'],
                         'tax_number'   => $tax['tax_number'],
                         'updated_by_id'=> Auth::id(),
                         'updated_at' => now(),
                     ];
                 }
 
                 CustomerVendorTaxType::insert($taxes);
             }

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
            return $record;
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
        $customerVendor = $this->model->CompanyFilter()->with('chartOfAccount')
        ->when($type,function($query)use($type){
            $query->where('type',$type);
        })->when(request()->has('with_out_linkage'),function($query){
            if(request()->boolean('with_out_linkage')){
                $query->whereNull('chart_of_account_id');
            }
        })->when(request()->has('with_linkage'),function($query){
            if(request()->boolean('with_linkage')){
                $query->whereHas('chartOfAccount');
            }
        })
        ->when(request()->has('with_account_id'),function($query) {
            $query->orWhere('chart_of_account_id', request()->string('with_account_id'));
        })->get();
        
        return $customerVendor;
    } 
}
