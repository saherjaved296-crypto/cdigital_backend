<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Store;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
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

        return view('admin.users.index', [
            'users' => User::whereDoesntHave('roles', function ($query) {
                $query->where('name', 'Super Admin');
            })->filter(request(['search']))->paginate($row)->appends(request()->query()),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create', [
            'roles' => Role::where('name','!=','Super Admin')->get(),
            'companies' => Company::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|max:50',
            'email' => 'required|email|max:50|unique:users,email',
            'username' => 'required|min:4|max:25|alpha_dash:ascii|unique:users,username',
            'password' => 'min:6|required_with:password_confirmation',
            'password_confirmation' => 'min:6|same:password',
            'company_id'=>'required',
            'role'=>'required',
        ];
        
        $validatedData = $request->validate($rules);  
        
        // dd($validatedData);
        $validatedData['password'] = Hash::make($request->password);

        
        $user = User::create($validatedData);

        if($request->role) {
            $user->assignRole(Role::findById($request->role)->name);
        }

        return Redirect::route('users.index')->with('success', 'New User has been created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', [
            'userData' => $user,
            'roles' => Role::where('name','!=','Super Admin')->get(),
            'companies' => Company::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $rules = [
            'name' => 'required|max:50',
            'photo' => 'image|file|max:1024',
            'email' => 'required|email|max:50|unique:users,email,'.$user->id,
            'username' => 'required|min:4|max:25|alpha_dash:ascii|unique:users,username,'.$user->id,
            'company_id'=>'required',
            'role'=>'required'
        ];
        
       

        if($request->password || $request->confirm_password) {
            $rules['password'] = 'min:6|required_with:password_confirmation';
            $rules['password_confirmation'] = 'min:6|same:password';
        }

        $validatedData = $request->validate($rules);
        $validatedData['password'] = Hash::make($request->password);

       
       
        $userData = User::findOrFail($user->id);
        $userData->update($validatedData);

        if($request->role) {
            // dd(Role::findById($request->role)->name);
            $userData->syncRoles(Role::findById($request->role)->name);
        }

        return Redirect::route('users.index')->with('success', 'User has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,User $user)
    {
        $user->delete();
      
        $paginator = User::select('id')->paginate(15);
        $redirect = ($request->page <= $paginator->lastPage()) ? $request->page :$paginator->lastPage() ;
        return redirect()->route('role.index',['page'=>$redirect])->with('success', 'Role Delete Successfully.');
        
    }
}
