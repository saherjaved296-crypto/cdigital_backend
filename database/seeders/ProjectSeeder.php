<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('projects')->insert([
            [
                'company_id' => 1,
                'name' => 'Project Alpha',
                'code' => 'PA001',
                'description' => 'Description for Project Alpha',
                'status' => 'active',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'name' => 'Project Beta',
                'code' => 'PB002',
                'description' => 'Description for Project Beta',
                'status' => 'inactive',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'name' => 'Project Gamma',
                'code' => 'PG003',
                'description' => 'Description for Project Gamma',
                'status' => 'active',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'name' => 'Project Delta',
                'code' => 'PD004',
                'description' => 'Description for Project Delta',
                'status' => 'inactive',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'name' => 'Project Epsilon',
                'code' => 'PE005',
                'description' => 'Description for Project Epsilon',
                'status' => 'active',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
