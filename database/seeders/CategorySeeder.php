<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('categories')->insert([
            [
                'name' => 'Electronics',
                'parent_id' => null,
                'status' => 'ACTIVE',
                'description' => 'Electronic gadgets and devices',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Computers & Accessories',
                'parent_id' => 1,
                'status' => 'ACTIVE',
                'description' => 'Laptops, desktops, and accessories',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Mobile Phones & Accessories',
                'parent_id' => 1,
                'status' => 'ACTIVE',
                'description' => 'Smartphones, cases, and accessories',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Wearable Technology',
                'parent_id' => 1,
                'status' => 'ACTIVE',
                'description' => 'Smartwatches, fitness trackers, and VR headsets',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Audio & Video',
                'parent_id' => 1,
                'status' => 'ACTIVE',
                'description' => 'Speakers, headphones, and home entertainment',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Gaming',
                'parent_id' => 1,
                'status' => 'ACTIVE',
                'description' => 'Gaming consoles, accessories, and peripherals',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Cameras & Photography',
                'parent_id' => 1,
                'status' => 'ACTIVE',
                'description' => 'Digital cameras, drones, and accessories',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Smart Home Devices',
                'parent_id' => 1,
                'status' => 'ACTIVE',
                'description' => 'Smart home automation, security, and IoT devices',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
