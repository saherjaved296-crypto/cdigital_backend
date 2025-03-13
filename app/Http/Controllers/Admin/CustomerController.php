<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use Illuminate\Validation\Rule;
use App\Helpers\ResponseHelper;
use App\Models\CustomerAndVendor;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\CustomerRequest;
use App\Models\Type;

class CustomerController extends Controller
{
    //
        /**
     * Display a listing of the resource.
     */
    private $customerRepository;
    public function __construct(CustomerRepositoryInterface $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }
    public function index()
    {    
         $customers = $this->customerRepository->all();
         return response()->json($customers);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.customer.create');
    }
    public function getCountries(){
        $countries = $this->customerRepository->getCountries();
        return ResponseHelper::success($countries,201);
    }
    public function getCities(){
        $cities = $this->customerRepository->getCities();

        return ResponseHelper::success($cities,201);
    }
    /**
     * Store a newly created resource in storage.
     */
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
            'type'=>'CUSTOMER',
            'country'=>$request->country_id?$request->country_id:null,
            'city'=>$request->city_id?$request->city_id:null,
        ];
        $customer = $this->customerRepository->create($data);
        if ($customer) {
            return ResponseHelper::success($customer,201);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerAndVendor $company)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerAndVendor $customer)
    {
        return response()->json($this->customerRepository->find($customer->id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CustomerRequest $request, $id)
    {
        $validated = $request->validated();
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
        

        $customer = $this->customerRepository->update($id, $data);
       
        return ResponseHelper::success($customer,201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,CustomerAndVendor $customer)
    {
        $this->customerRepository->delete($customer->id);

        return response()->json([
            'customers' => $this->customerRepository->all(),
            'message'=>'Customer deleted successfully',
        ],200);

        // $customer->delete();
        // $customer->contacts()->delete();
        // $paginator = CustomerAndVendor::select('id')->paginate(15);
        // $redirect = ($request->page <= $paginator->lastPage()) ? $request->page :$paginator->lastPage() ;
        // return redirect()->route('company.index',['page'=>$redirect])->with('success', 'Company Delete Successfully.');
        
    }
}
