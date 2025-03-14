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
        // return $this->model->select('id','name','ntn_no','email','telephone_no')->where('type','CUSTOMER')->get();

        $customers =  $this->model::where('type','CUSTOMER')->select('id','name','ntn_no','email','telephone_no')->filter(request(['search']))->paginate($row)->appends(request()->query());
       
        
        return $customers;
    }

    public function getCountries(){
      $countries = Type::where('parent_id',3)->get();
      return $countries;
    }
    public function getCities(){
      $cities = Type::where('parent_id',4)->get();
      return $cities;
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
}
