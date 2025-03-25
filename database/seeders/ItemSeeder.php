<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('items')->insert([
            [
                'name' => 'Item 1',
                'code' => 'ITM001',
                'unit_id' => 16,
                'category_id' => 1,
                'sub_category_id' => 2,
                'status' => 'ACTIVE',
                'description' => 'Description for Item 1',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Item 2',
                'code' => 'ITM002',
                'unit_id' => 17,
                'category_id' => 2,
                'sub_category_id' => 3,
                'status' => 'BLOCKED',
                'description' => 'Description for Item 2',
                'created_by_id' => 2,
                'updated_by_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Item 3',
                'code' => 'ITM003',
                'unit_id' => 18,
                'category_id' => 1,
                'sub_category_id' => 4,
                'status' => 'ACTIVE',
                'description' => 'Description for Item 3',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
