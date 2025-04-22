<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::beginTransaction();
        $super_admin = User::create([
            'name' => 'Super Admin',
            'username' => 'admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('password'),
            'status' => 'ACTIVE',
        ]);

        $super_admin->assignRole('Super Admin');

        $company_admin = User::create([
            'name' => 'Company Admin',
            'username' => 'company_admin',
            'email' => 'companyadmin@gmail.com',
            'password' => Hash::make('password'),
            'status' => 'ACTIVE',
            'company_id' => 1,
        ]);

        $company_admin->assignRole('Company Admin');

        DB::commit();
    
    }
}
