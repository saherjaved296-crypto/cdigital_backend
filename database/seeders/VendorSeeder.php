<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('customer_and_vendors')->insert([
            [
                'commpany_id' => 1,
                'name' => 'ABC Supplies',
                'management_notes' => 'Reliable vendor for office supplies.',
                'address' => '123 Vendor Street, Industrial Area',
                'phone_number' => '123-456-7890',
                'ntn_no' => 'NTN123456',
                'email' => 'vendor@abc.com',
                'type' => 'VENDOR',
                'created_by_id' => 1, 
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'company_id' => 1,
                'name' => 'XYZ Retail',
                'management_notes' => 'Customer account for retail store.',
                'address' => '456 Customer Road, Downtown',
                'phone_number' => '987-654-3210',
                'ntn_no' => 'NTN654321',
                'email' => 'customer@xyz.com',
                'type' => 'CUSTOMER',
                'created_by_id' => 1,
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
