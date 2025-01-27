<?php

namespace App\Http\Controllers\Admin;

use App\Models\Module;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;

class ModuleController extends Controller
{
    public function index()
    {
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }

        return view('admin.module.index', [
            'modules' => Module::filter(request(['search']))
                ->paginate($row)
                ->appends(request()->query()),
        ]);
        
    }

    public function create()
    {
        return view('admin.module.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|regex:/^[\pL\s]+$/u|min:3|max:50',
        ]);

    
        $super_admin = Role::where('name', 'Super Admin')->first();

      
        try {
            DB::beginTransaction();
            $module = Module::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                
            ]);

            $permissions = ['index', 'create', 'show', 'edit', 'update', 'store', 'destroy', 'approve', 'download', 'all'];

            $permission_array = [];

            foreach ($permissions as $permission) {
                array_push($permission_array, [
                    'name' => "$module->slug.$permission",
                    'module_id' => $module->id,
                    'guard_name' => 'web',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

            Permission::insert($permission_array);

            $permissions = Permission::where('module_id', $module->id)->get();

            $super_admin->givePermissionTo($permissions);

            DB::commit();

            return redirect()->route('module.index')->with('success', 'Module Created Successfully');
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Module Creation Error : ' . $th->getMessage());
            return back()->with('error', 'Operation Faild.');
        }
    }

    public function edit(Module $module)
    {
     
        return view('admin.module.edit', [
            'module' => $module
        ]);
    }

    public function update(Request $request, Module $module)
    {
        $request->validate([
            'name' => 'required|regex:/^[\pL\s]+$/u|min:3|max:50',
        ]);

       $super_admin = Role::where('name', 'Super Admin')->first();

      
        try {
            DB::beginTransaction();
            Module::where('id', $module->id)->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
            ]);

            $module->permissions()->delete();

            $permissions = ['index', 'create', 'show', 'edit', 'update', 'store', 'destroy', 'approve', 'download', 'all'];

            $permission_array = [];

            foreach ($permissions as $permission) {
                array_push($permission_array, [
                    'name' => "$module->slug.$permission",
                    'module_id' => $module->id,
                    'guard_name' => 'web',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

            Permission::insert($permission_array);

            $permissions = Permission::where('module_id', $module->id)->get();

            $super_admin->givePermissionTo($permissions);

            DB::commit();

            return redirect()->route('module.index')->with('success', 'Module Updated Successfully');
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Module Creation Error : ' . $th->getMessage());
            return back()->with('error', 'Operation Faild.');
        }
    }

    public function destroy(Request $request,Module $module)
    {
        $module->permissions()->delete();
        $module->delete();
      
        $paginator = Module::select('id')->paginate(15);
        $redirect = ($request->page <= $paginator->lastPage()) ? $request->page :$paginator->lastPage() ;
        return redirect()->route('module.index',['page'=>$redirect])->with('success', 'Module Delete Successfully.');
        // return back()->with('success', 'Module Delete Successfully.');
    }
}
