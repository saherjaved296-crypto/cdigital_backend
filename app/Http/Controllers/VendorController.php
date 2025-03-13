<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\VendorRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\CustomerAndVendor;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\CustomerRequest;
class VendorController extends Controller
{
    protected $vendorRepository;

    public function __construct(VendorRepositoryInterface $vendorRepository)
    {
        $this->vendorRepository = $vendorRepository;
    }

    public function index()
    {
        $vendors = $this->vendorRepository->all();
        return response()->json($vendors);
    }

    public function show($id)
    {
        $vendor = $this->vendorRepository->find($id);
        return response()->json($vendor);
    }
    public function edit($id)
    {
        $vendor = $this->vendorRepository->find($id);
        return response()->json($vendor);
    }

    public function store(CustomerRequest $request)
    {
        $validatedData = $request->validated();

        
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'telephone_no' => $request->telephone_no,
            'ntn_no' => $request->ntn_no,
            'management_notes'=>$request->management_notes,
            'address'=>$request->address,
            'contact_person'=>$request->contact_person,
            'designation'=>$request->designation,
            'fax'=>$request->fax,
            'type'=>'VENDOR',
           'country'=>$request->country_id?$request->country_id:null,
            'city'=>$request->city_id?$request->city_id:null,uest->mycity,
        ];
        $vendor = $this->vendorRepository->create($data);
        if ($vendor) {
            return ResponseHelper::success($vendor,201);
        }
    }

    public function update(CustomerRequest $request, $id)
    {
        $validatedData = $request->validated();

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'telephone_no' => $request->telephone_no,
            'ntn_no' => $request->ntn_no,
            'management_notes'=>$request->management_notes,
            'address'=>$request->address,
            'contact_person'=>$request->contact_person,
            'designation'=>$request->designation,
            'fax'=>$request->fax,
            'country'=>$request->country_id?$request->country_id:null,
            'city'=>$request->city_id?$request->city_id:null,
        ];
        

        $vendor = $this->vendorRepository->update($id, $data);
        if ($vendor) {
            return ResponseHelper::success($vendor,201);
        }

    }

    public function destroy($id)
    {
        $this->vendorRepository->delete($id);
        return response()->json($vendors);
    }
}
