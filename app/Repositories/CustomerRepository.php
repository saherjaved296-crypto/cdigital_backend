<?php

namespace App\Repositories;

use App\Models\CustomerAndVendor;
use App\Models\Type;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class CustomerRepository implements CustomerRepositoryInterface
{
    protected $model;

    public function __construct(CustomerAndVendor $model)
    {
        $this->model = $model;
    }

    public function all()
    {
         $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }

        $customers =  $this->model::where('type','CUSTOMER')->select('id','name','ntn_no','email','telephone_no')->filter(request(['search']))->latest()->paginate($row)->appends(request()->query());
       
        
        return $customers;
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
        // $model->contacts()->delete();
        return $model;
    }

    public function getCustomers()
    {
        return $this->model->where('type', 'CUSTOMER')
        ->whereHas('chartOfAccount')->with('chartOfAccount')->get();
    } 

    public function getCustomerVendor($type)
    {
        $customerVendor = $this->model->CompanyFilter()->where('type',$type)->when('with_out_account');
        return $this->model->where('type', 'CUSTOMER')->whereNull('chart_of_account_id')->get();
    } 

    public function getNewVendors()
    {
        return $this->model->where('type', 'VENDOR')->whereNull('chart_of_account_id')->get();
    } 
}
