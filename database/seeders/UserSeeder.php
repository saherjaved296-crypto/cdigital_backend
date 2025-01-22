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
        $admin = User::create([
            'name' => 'Super Admin',
            'username' => 'admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('password'),
            'status' => 'Active',
        ]);

        $admin->assignRole('Super Admin');
        DB::commit();
    
    }
}
