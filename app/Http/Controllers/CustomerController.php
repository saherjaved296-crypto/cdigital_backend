<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\CustomerRepositoryInterface;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    protected $customerRepository;

    public function __construct(CustomerRepositoryInterface $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }

    public function index()
    {
        $customers = $this->customerRepository->all();
        return response()->json($customers);
    }

    public function show($id)
    {
        $customer = $this->customerRepository->find($id);
        return response()->json($customer);
    }

    public function store(Request $request)
    {
        $customer = $this->customerRepository->create($request->all());
        return response()->json($customer, 201);
    }

    public function update(Request $request, $id)
    {
        $customer = $this->customerRepository->update($id, $request->all());
        return response()->json($customer);
    }

    public function destroy($id)
    {
        $this->customerRepository->delete($id);
        return response()->json(null, 204);
    }
}
