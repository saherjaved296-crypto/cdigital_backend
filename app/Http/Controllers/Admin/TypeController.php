<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Store;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Models\Type;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rules\Password;

class TypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }

        return view('admin.type.index', [
            'types' => Type::with('parent')
            ->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('parent_id', 'desc')
            ->filter(request(['search']))->paginate($row)->appends(request()->query()),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.type.create', [
            'parents' => Type::where('parent_id',NULL)->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $rules = [
            'name' => 'required|max:50',
            'description' => 'nullable',
            'parent_id' => 'nullable'
        ];
        
        $validatedData = $request->validate($rules);

        
        $user = Type::create($validatedData);

        

        return Redirect::route('type.index')->with('success', 'New Type has been created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Type $type)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Type $type)
    {
        return view('admin.type.edit', [
            'typeData' => $type,
            'parents' => Type::where('parent_id',NULL)->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Type $type)
    {
        $rules = [
            'name' => 'required|max:50',
            'description' => 'nullable',
            'parent_id' => 'nullable'
        ];
        
        $validatedData = $request->validate($rules);
        
        $typeData = Type::findOrFail($type->id);
        $typeData->update($validatedData);


        return Redirect::route('type.index')->with('success', 'Type has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,Type $type)
    {
        $type->delete();
      
        $paginator = Type::select('id')->paginate(15);
        $redirect = ($request->page <= $paginator->lastPage()) ? $request->page :$paginator->lastPage() ;
        return redirect()->route('type.index',['page'=>$redirect])->with('success', 'Type Delete Successfully.');
        
    }
}
