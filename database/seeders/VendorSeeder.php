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
                'name' => 'ABC Supplies',
                'management_notes' => 'Reliable vendor for office supplies.',
                'address' => '123 Vendor Street, Industrial Area',
                'contact_person' => 'John Doe',
                'telephone_no' => '123-456-7890',
                'ntn_no' => 'NTN123456',
                'designation' => 'Manager',
                'fax' => '123-456-7891',
                'email' => 'vendor@abc.com',
                'type' => 'VENDOR',
                'created_by_id' => 1, 
                'updated_by_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'XYZ Retail',
                'management_notes' => 'Customer account for retail store.',
                'address' => '456 Customer Road, Downtown',
                'contact_person' => 'Jane Smith',
                'telephone_no' => '987-654-3210',
                'ntn_no' => 'NTN654321',
                'designation' => 'Owner',
                'fax' => '987-654-3211',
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
