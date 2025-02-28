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
        // $vendor = $this->vendorRepository->create($request->all());
        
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
           
            // 'country_id'=>$request->mycountry,
            // 'city_id'=>$request->mycity,

            // 'created_by_id'=>Auth::user()->id,
            // 'updated_by_id'=>Auth::user()->id,
        ];
        $vendor = $this->vendorRepository->create($data);
        return response()->json([
            'message'=>'Vendor created successfully',
        ],200);
    }

    public function update(Request $request, $id)
    {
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
        ];
        

        $vendor = $this->vendorRepository->update($id, $data);
        return response()->json([
            'message'=>'Vendor updated successfully',
            'vendor'=> $vendor,
        ],200);
    }

    public function destroy($id)
    {
        $this->vendorRepository->delete($id);
        return response()->json($vendors);
    }
}
