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
                'customer_id' => 1,
                'name' => 'Project Alpha',
                'code' => 'PA001',
                'description' => 'Description for Project Alpha',
                'status' => 'ACTIVE',
                'budget' => 2000,
                'po_no' => 'PO-123',
                'po_date' => '2025-03-15',
                'completion_date' => '2025-03-15',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'customer_id' => 2,
                'name' => 'Project Beta',
                'code' => 'PB002',
                'description' => 'Description for Project Beta',
                'status' => 'ACTIVE',
                'budget' => 3000,
                'po_no' => 'PO-123',
                'po_date' => '2025-03-15',
                'completion_date' => '2025-03-15',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'customer_id' => 3,
                'name' => 'Project Gamma',
                'code' => 'PG003',
                'description' => 'Description for Project Gamma',
                'status' => 'ACTIVE',
                'budget' => 4000,
                'po_no' => 'PO-123',
                'po_date' => '2025-03-15',
                'completion_date' => '2025-03-15',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'customer_id' => 1,
                'name' => 'Project Delta',
                'code' => 'PD004',
                'description' => 'Description for Project Delta',
                'status' => 'ACTIVE',
                'budget' => 3000,
                'po_no' => 'PO-123',
                'po_date' => '2025-03-15',
                'completion_date' => '2025-03-15',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'customer_id' => 2,
                'name' => 'Project Epsilon',
                'code' => 'PE005',
                'description' => 'Description for Project Epsilon',
                'status' => 'ACTIVE',
                'budget' => 5000,
                'po_no' => 'PO-123',
                'po_date' => '2025-03-15',
                'completion_date' => '2025-03-15',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
