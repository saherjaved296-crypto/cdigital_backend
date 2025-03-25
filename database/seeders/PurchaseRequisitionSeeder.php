<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PurchaseRequisitionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('purchase_requisitions')->insert([
            [
                'company_id' => 1,
                'title' => 'Purchase Requsisition 1',
                'pr_no' => 'PR-00001',
                'requisition_date' => '2025-03-15',
                'requisition_type_id' => 1,
                'project_id' => 1,
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'title' => 'Purchase Requsisition 2',
                'pr_no' => 'PR-00001',
                'requisition_date' => '2025-03-17',
                'requisition_type_id' => 1,
                'project_id' => 2,
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
