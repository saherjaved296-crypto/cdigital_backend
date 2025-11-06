<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Module;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $modules = Module::all();
        $super_admin = Role::where('name', 'Super Admin')->first();


        DB::beginTransaction();

        foreach ($modules as $module) {
                $permissions = Permission::where('module_id', $module->id)->get();

                if ($permissions->isEmpty()) {
                    $permissions = ['read', 'write', 'edit', 'delete', 'approve' ,'download', 'reject','all'];
                    // $permissions = ['unpost','reject'];

                    $permission_array = [];

                    foreach ($permissions as $permission) {
                        array_push($permission_array, [
                            'name' => $permission."-".$module->slug,
                            'module_id' => $module->id,
                            'guard_name' => 'web',
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                        ]);
                    }

                    Permission::insert($permission_array);

                    $permissions = Permission::where('module_id', $module->id)->get();

                    $super_admin->givePermissionTo($permissions);
                }
            }
        DB::commit();
    }
}
