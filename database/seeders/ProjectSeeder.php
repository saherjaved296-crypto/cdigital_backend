<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        DB::table('projects')->insert(
            [
  [
    'id' => 1,
    'company_id' => 1,
    'customer_id' => 1,
    'name' => 'Project ABC',
    'code' => 'PJD-25-00001',
    'po_total_price' => '580000.00',
    'budget_total_price' => '0.00',
    'description' => '<p>Project Creation</p>',
    'status' => 'ACTIVE',
    'po_no' => 'PO1234',
    'po_date' => '2025-05-07',
    'completion_date' => '2025-05-29',
    'date_of_creation' => NULL,
    'date_of_approval' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => 2,
    'deleted_at' => NULL,
    'created_at' => '2025-05-08 10:24:21',
    'updated_at' => '2025-05-08 10:24:21',
  ],
  [
    'id' => 4,
    'company_id' => 1,
    'customer_id' => 2,
    'name' => 'Project XYZ',
    'code' => 'PJD-25-00002',
    'po_total_price' => '350000.00',
    'budget_total_price' => '0.00',
    'description' => '<p>Project xyz</p>',
    'status' => 'ACTIVE',
    'po_no' => 'xyz1234',
    'po_date' => '2025-04-29',
    'completion_date' => '2025-05-29',
    'date_of_creation' => NULL,
    'date_of_approval' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => 2,
    'deleted_at' => NULL,
    'created_at' => '2025-05-08 10:28:37',
    'updated_at' => '2025-05-08 10:28:37',
  ],
]
        );
    }
}
