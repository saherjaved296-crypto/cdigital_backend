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
                'name' => 'Laptop',
                'code' => 'LAP001',
                'unit_id' => 1,
                'category_id' => 1,
                'sub_category_id' => 2,
                'status' => 1,
                'description' => 'High-performance laptop',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Smartphone',
                'code' => 'SMP002',
                'unit_id' => 1,
                'category_id' => 1,
                'sub_category_id' => 3,
                'status' => 1,
                'description' => 'Latest model smartphone',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Smartwatch',
                'code' => 'SMW003',
                'unit_id' => 2,
                'category_id' => 2,
                'sub_category_id' => 4,
                'status' => 1,
                'description' => 'Wearable tech device',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Tablet',
                'code' => 'TAB004',
                'unit_id' => 1,
                'category_id' => 1,
                'sub_category_id' => 3,
                'status' => 1,
                'description' => 'Portable touch screen device',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Wireless Earbuds',
                'code' => 'EAR005',
                'unit_id' => 3,
                'category_id' => 2,
                'sub_category_id' => 5,
                'status' => 1,
                'description' => 'Bluetooth earbuds',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Bluetooth Speaker',
                'code' => 'SPK006',
                'unit_id' => 3,
                'category_id' => 2,
                'sub_category_id' => 5,
                'status' => 1,
                'description' => 'Portable sound speaker',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Smart TV',
                'code' => 'TV007',
                'unit_id' => 4,
                'category_id' => 3,
                'sub_category_id' => 6,
                'status' => 1,
                'description' => 'High-resolution smart TV',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Gaming Console',
                'code' => 'GMC008',
                'unit_id' => 5,
                'category_id' => 3,
                'sub_category_id' => 6,
                'status' => 1,
                'description' => 'Next-gen gaming console',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Digital Camera',
                'code' => 'CAM009',
                'unit_id' => 6,
                'category_id' => 4,
                'sub_category_id' => 7,
                'status' => 1,
                'description' => 'High-quality photography camera',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'VR Headset',
                'code' => 'VRH010',
                'unit_id' => 7,
                'category_id' => 4,
                'sub_category_id' => 8,
                'status' => 1,
                'description' => 'Virtual reality headset',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
