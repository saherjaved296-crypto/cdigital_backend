<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectBoqSeeder extends Seeder
{
    public function run()
    {
        DB::table('project_boqs')->insert(
            [
  [
    'id' => 1,
    'project_id' => 1,
    'sub_category_id' => NULL,
    'item_id' => 1,
    'quantity' => 10,
    'po_unit_price' => '10000.00',
    'budget_unit_price' => '8000.00',
    'description' => NULL,
    'created_by_id' => NULL,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => NULL,
    'updated_at' => NULL,
  ],
  [
    'id' => 2,
    'project_id' => 1,
    'sub_category_id' => NULL,
    'item_id' => 2,
    'quantity' => 15,
    'po_unit_price' => '12000.00',
    'budget_unit_price' => '10000.00',
    'description' => NULL,
    'created_by_id' => NULL,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => NULL,
    'updated_at' => NULL,
  ],
  [
    'id' => 3,
    'project_id' => 1,
    'sub_category_id' => NULL,
    'item_id' => 3,
    'quantity' => 20,
    'po_unit_price' => '15000.00',
    'budget_unit_price' => '12000.00',
    'description' => NULL,
    'created_by_id' => NULL,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => NULL,
    'updated_at' => NULL,
  ],
  [
    'id' => 4,
    'project_id' => 4,
    'sub_category_id' => NULL,
    'item_id' => 1,
    'quantity' => 10,
    'po_unit_price' => '30000.00',
    'budget_unit_price' => '20000.00',
    'description' => NULL,
    'created_by_id' => NULL,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => NULL,
    'updated_at' => NULL,
  ],
  [
    'id' => 5,
    'project_id' => 4,
    'sub_category_id' => NULL,
    'item_id' => 2,
    'quantity' => 5,
    'po_unit_price' => '10000.00',
    'budget_unit_price' => '8000.00',
    'description' => NULL,
    'created_by_id' => NULL,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => NULL,
    'updated_at' => NULL,
  ],
]
        );
    }
}
