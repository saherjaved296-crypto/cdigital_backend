<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\BankReconcilition;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class BankReconciliationController extends Controller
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

        return view('admin.bank-reconcilation.index', [
            'bank_reconcilations' => BankReconcilition::filter(request(['search']))->paginate($row)->appends(request()->query()),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.bank-reconcilation.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|max:50',
            'legal_name' => 'nullable',
            'code' => 'required|min:3|max:25|unique:companies,code',
            'description' => 'nullable|min:4',
            'logo' => 'required|image|max:500',
            'phone.*' => 'required|string|min:7|max:15', // Validate each phone input
            'fax.*'   => 'required|string',
        ];
        
        $validatedData = $request->validate($rules);  
        
        if ($file = $request->file('logo')) {
            $imageName = $request->file('logo')->store('company', 'public');

            $imageURL = request()->getSchemeAndHttpHost() . '/storage/' .$imageName;
        }else{
            return back()->with('error', 'File Not Found');
        }
        
        $company = BankReconcilition::create([
            'name' => $validatedData['name'],
            'legal_name' => $validatedData['legal_name'],
            'code' => $validatedData['code'],
            'description' => $validatedData['description'],
            'logo' => $imageURL,
            'created_by_id' => Auth::id(),
            'updated_by_id' => Auth::id(),
        ]);
    
        // Save 'phone' and 'fax' arrays if provided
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


        return Redirect::route('bank-reconcilation.index')->with('success', 'New Company has been created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(BankReconcilition $company)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BankReconcilition $bank_reconcilation)
    {
        return view('admin.bank-reconcilation.edit', [
            'bank_reconcilation' => $bank_reconcilation,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BankReconcilition $company)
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
        $companyData = BankReconcilition::findOrFail($company->id);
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
    public function destroy(Request $request,BankReconcilition $company)
    {
        $company->delete();
        $company->contacts()->delete();
        $paginator = BankReconcilition::select('id')->paginate(15);
        $redirect = ($request->page <= $paginator->lastPage()) ? $request->page :$paginator->lastPage() ;
        return redirect()->route('company.index',['page'=>$redirect])->with('success', 'Company Delete Successfully.');
        
    }
}
