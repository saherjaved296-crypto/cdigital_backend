<?php

namespace Database\Seeders;

use App\Models\Module;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class NewModulesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $super_admin = Role::where('name', 'Super Admin')->first();
        //
        $modules = [
            // Newly Created Moduless
            'Asset',
            'Disposal',
            'Depriciation',
            'Asset Report',

            'Operating Agreement',
            'Rental Expense Voucher',
            'Rental Bank Payment Voucher',
        ];

        foreach ($modules as $module) {
            $moduleObj = Module::create([
                'name' => $module,
                'slug' => Str::slug($module),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $permissions = ['read', 'write', 'edit', 'delete', 'approve', 'download', 'reject', 'unpost', 'all'];

            $permission_array = [];

            foreach ($permissions as $permission) {
                array_push($permission_array, [
                    'name' => $permission.'-'.$moduleObj->slug,
                    'module_id' => $moduleObj->id,
                    'guard_name' => 'web',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

            Permission::insert($permission_array);

            $permissions = Permission::where('module_id', $moduleObj->id)->get();

            $super_admin->givePermissionTo($permissions);
        }
    }
}
