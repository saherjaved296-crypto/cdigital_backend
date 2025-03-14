<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\VendorRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Helpers\ResponseHelper;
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

        $vendor = $this->vendorRepository->create($request->all());
       
        return ResponseHelper::success($vendor,201);
        
    }

    public function update(CustomerRequest $request, $id)
    {
        $validatedData = $request->validated();

        $vendor = $this->vendorRepository->update($id, $request->all());
        
        return ResponseHelper::success($vendor,201);
    }

    public function destroy($id)
    {
        $this->vendorRepository->delete($id);
        return response()->json($vendors);
    }
}
