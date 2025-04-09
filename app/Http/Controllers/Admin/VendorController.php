<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\CustomerAndVendor;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    //
     //
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }

        return view('admin.vendor.index', [
            'vendors' => CustomerAndVendor::filter(request(['search']))->paginate($row)->appends(request()->query()),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.vendor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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
            'type'=>'VENDOR',
            'country_id'=>$request->mycountry,
            'city_id'=>$request->mycity,
            'created_by_id'=>Auth::user()->id,
            'updated_by_id'=>Auth::user()->id,
        ];
       
        $customer = $this->customerRepository->create($data);
        return response()->json([
            'message'=>'Vendor created successfully',
        ]);
       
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
    public function edit(CustomerAndVendor $vendor)
    {
        return view('admin.vendor.edit', [
            'vendor' => $vendor,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CustomerAndVendor $company)
    {
        $rules = [
            'name' => 'required|max:50',
            'legal_name' => 'nullable',
            'code' => ['required','min:3','max:25',
            Rule::unique('companies')->ignore($company->id)->whereNull('deleted_at'),],
            'description' => 'nullable|min:4' 
        ];
        
       

        if($request->password || $request->confirm_password) {
            $rules['logo'] = 'required|image';
        }

        $validatedData = $request->validate($rules);

       
        if ($file = $request->file('logo')) {
            $imageName = $request->file('logo')->store('company', 'public');

            $imageURL = request()->getSchemeAndHttpHost() . '/storage/' .$imageName;
        }else{
            return back()->with('error', 'File Not Found');
        }

        $validatedData =[
            'updated_by_id' => Auth::id(),
        ];
        $companyData = CustomerAndVendor::findOrFail($company->id);
        $companyData->update($validatedData);

        $companyData->contacts()->delete();

        if ($request->has('phone') && $request->has('fax')) {
            foreach ($request->phone as $index => $phone) {
                $fax = $request->fax[$index] ?? null;
    
                // Save phone and fax to a related table (example: 'company_contacts')
                $company->contacts()->create([
                    'telephone_no' => $phone,
                    'fax_no'   => $fax,
                ]);
            }
        }


        return Redirect::route('company.index')->with('success', 'Company has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,CustomerAndVendor $company)
    {
        $company->delete();
        $company->contacts()->delete();
        $paginator = CustomerAndVendor::select('id')->paginate(15);
        $redirect = ($request->page <= $paginator->lastPage()) ? $request->page :$paginator->lastPage() ;
        return redirect()->route('company.index',['page'=>$redirect])->with('success', 'Company Delete Successfully.');
        
    }
}
