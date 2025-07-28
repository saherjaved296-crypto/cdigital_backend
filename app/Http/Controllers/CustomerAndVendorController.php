<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\CustomerAndVendorRepositoryInterface;
use Illuminate\Http\Request;

class CustomerAndVendorController extends Controller
{
    protected $customerAndVendorRepository;

    public function __construct(CustomerAndVendorRepositoryInterface $customerAndVendorRepository)
    {
        $this->customerAndVendorRepository = $customerAndVendorRepository;
    }

    public function index($type)
    {
        $customerAndVendors = $this->customerAndVendorRepository->all($type);
        return ResponseHelper::success($customerAndVendors);
    }
    public function getTaxes(){
        $taxes = $this->customerAndVendorRepository->getTaxes();
        return ResponseHelper::success($taxes);
    }

    public function show($type,$id)
    {
        $customerAndVendor = $this->customerAndVendorRepository->find($type,$id);
        return ResponseHelper::success($customerAndVendor);
    }

    public function store($type,Request $request)
    {
        $customerAndVendor = $this->customerAndVendorRepository->create($type,$request->all());
       
        if($customerAndVendor['success'] == true){
            return ResponseHelper::success($customerAndVendor,201);
        }

        return ResponseHelper::error($customerAndVendor['message'],400);
    }

    public function update($type,Request $request, $id)
    {
        $customerAndVendor = $this->customerAndVendorRepository->update($type,$id, $request->all());
        return ResponseHelper::success($customerAndVendor);
    }

    public function destroy($type,$id)
    {
        $this->customerAndVendorRepository->delete($type,$id);
        return ResponseHelper::success(null);
    }

    public function getCustomerVendor($type)
    {
        $customerAndVendors = $this->customerAndVendorRepository->getCustomerVendor($type);
        return ResponseHelper::success($customerAndVendors);
    }
}
