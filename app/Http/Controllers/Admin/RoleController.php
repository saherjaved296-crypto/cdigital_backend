<?php

namespace App\Http\Controllers\Admin;

use App\Models\Module;
use App\Models\RoleModel;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\RolePermission;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authUserRole = Auth::user()->roles()->first();
        $roles = Role::paginate(15);
        return view('admin.role.index')->with('roles', $roles);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $modules = Module::with('permissions')->get();
        return view('admin.role.create', compact('modules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => ['required', Rule::unique('roles')],
        ]);

        $authUserRole = Auth::user()->roles()->first();
        
        try {
            DB::beginTransaction();
            $role = Role::create([
                'name' => $request->name,
                'module_id' => $request->module_id ?? $authUserRole->module_id,
                'parent_id' => $authUserRole->id,
                'guard_name' => 'web'
            ]);

            $permissions = collect($request->permissions)->map(function ($permission) use ($role) {
                return [
                    'role_id' => $role->id,
                    'permission_id' => $permission
                ];
            })->toArray();

            RolePermission::insert($permissions);
            DB::commit();

            return redirect()->route('role.index')->with('success', 'Role Created Successfully.');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->route('role.index')->with('error', $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
       
            $modules = Module::with(['permissions' => function ($query) use ($role) {
                $query->withCount(['rolePermission as is_active' => function ($query) use ($role) {
                    $query->where('role_id', $role->id);
                }]);
            }])->get();
       
            // dd($modules);
        return view('admin.role.edit', compact('role', 'modules'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        Validator::make($request->all(), [
            'name' => ['required', Rule::unique('roles')->ignore($role->id)],
        ]);

        $authUserRole = Auth::user()->roles()->first();
        try {
            DB::beginTransaction();
            $role->update([
                'name' => $request->name,
                'module_id' => $request->module_id ?? $authUserRole->module_id,
            ]);

            RolePermission::where('role_id', $role->id)->delete();

            $permissions = collect($request->permissions)->map(function ($permission) use ($role) {
                return [
                    'role_id' => $role->id,
                    'permission_id' => $permission
                ];
            })->toArray();

            RolePermission::insert($permissions);
            DB::commit();

            return redirect()->route('role.index')->with('success', 'Role Updated Successfully.');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->route('role.index')->with('error', $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,Role $role)
    {
        $role->delete();
      
        $paginator = Module::select('id')->paginate(15);
        $redirect = ($request->page <= $paginator->lastPage()) ? $request->page :$paginator->lastPage() ;
        return redirect()->route('role.index',['page'=>$redirect])->with('success', 'Role Delete Successfully.');
        
    }
}
