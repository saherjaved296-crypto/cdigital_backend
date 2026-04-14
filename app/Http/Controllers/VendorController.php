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
use App\Http\Requests\VendorRequest;
class VendorController extends Controller
{
    protected $vendorRepository;

    public function __construct(VendorRepositoryInterface $vendorRepository)
    {
        $this->vendorRepository = $vendorRepository;
    }

    public function index(Request $request)
{
    $perPage = $request->get('itemsPerPage', 10);

    $vendors = CustomerAndVendor::where('type', 'VENDOR')
        ->select('id', 'name', 'email', 'ntn_number', 'phone_number') // optimize
        ->paginate($perPage);

    return response()->json([
        'data' => $vendors
    ]);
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

    public function store(VendorRequest $request)
    {
        $validatedData = $request->validated();

        $vendor = $this->vendorRepository->create($request->all());
       
        return ResponseHelper::success($vendor,201);
    }

    public function update(VendorRequest $request, $id)
    {
        $validatedData = $request->validated();

        $vendor = $this->vendorRepository->update($id, $request->all());
        
        return ResponseHelper::success($vendor,201);
    }

    public function destroy($id)
    {
        $this->vendorRepository->delete($id);
        return response()->json(null);
    }
}
