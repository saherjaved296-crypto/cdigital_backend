<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Demography;
use App\Models\CustomerAndVendor;
class CustomerAndVendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Countries
        $Pakistan = Demography::create([
            'name' => 'Pakistan',
            'type' => 'COUNTRY',
            'parent_id' => null,
        ]);
        $china = Demography::create([
            'name' => 'China',
            'type' => 'COUNTRY',
            'parent_id' => null,
        ]);

        // Create Cities

        $islamabad = Demography::create([
                'name' => 'Islamabad',
                'type' => 'CITY',
                'parent_id' =>  $Pakistan->id, 
        ]);
        $lahore = Demography::create([
                'name' => 'Lahore',
                'type' => 'CITY',
                'parent_id' =>  $Pakistan->id, 
        ]);
        $karachi = Demography::create([
                'name' => 'Karachi',
                'type' => 'CITY',
                'parent_id' => $Pakistan->id, 
        ]);

        $beijing = Demography::create([
            'name' => 'Beijing',
            'type' => 'CITY',
            'parent_id' =>  $china->id, 
        ]);
        $chongqing = Demography::create([
            'name' => 'Chongqing',
            'type' => 'CITY',
            'parent_id' =>  $china->id, 
        ]);
        $shanghai = Demography::create([
            'name' => 'Shanghai',
            'type' => 'CITY',
            'parent_id' =>  $china->id, 
        ]);

        // Create Customers

        $customers = [
            [
                'company_id' => 1,
                'name' => 'Safi Khan',
                'management_notes' => 'lorem ipsum lorem ipsumlorem ipsum',
                'address' => 'chaklala scheme 3', 
                'phone_number' => '78766666666',
                'management_notes' => 'management notes',
                'ntn_number' => '4444444444444',
                'email' => 'john@example.com',
                'type' => 'CUSTOMER',
                'country_id'=>$Pakistan->id,
                'city_id'=>$islamabad->id,

            ],
            [
                'company_id' => 1,
                'name' => 'Smith',
                'management_notes' => 'lorem ipsum lorem ipsumlorem ipsum',
                'address' => 'chaklala scheme 3',
                'phone_number' => '78766666666',
                'management_notes' => 'management notes',
                'ntn_number' => '5443444844444',
                'email' => 'smith@example.com',
                'type' => 'CUSTOMER',
                'country_id'=>$Pakistan->id,
                'city_id'=>$karachi->id,

            ],
            [
                'company_id' => 1,
                'name' => 'Bright',
                'management_notes' => 'lorem ipsum lorem ipsumlorem ipsum',
                'address' => 'chaklala scheme 3',
                'phone_number' => '78766666666',
                'management_notes' => 'management notes',
                'ntn_number' => '2444444444444',
                'email' => 'bright@example.com',
                'type' => 'CUSTOMER',
                'country_id'=>$Pakistan->id,
                'city_id'=>$lahore->id,

            ],
        ];

        CustomerAndVendor::insert($customers);

        // Insert Vendors

        $vendors = [
            [
                'company_id' => 1,
                'name' => 'John Doe',
                'management_notes' => 'lorem ipsum lorem ipsumlorem ipsum',
                'address' => 'chaklala scheme 3',
                'phone_number' => '78766666666',
                'management_notes' => 'management notes',
                'ntn_number' => '4444444444444',
                'email' => 'doe@example.com',
                'type' => 'VENDOR',
                'country_id'=>$china->id,
                'city_id'=>$beijing->id,
            ],
            [
                'company_id' => 1,
                'name' => 'Mr Gold',
                'management_notes' => 'lorem ipsum lorem ipsumlorem ipsum',
                'address' => 'chaklala scheme 3',
                'phone_number' => '78766666666',
                'management_notes' => 'management notes',
                'ntn_number' => '5443444844444',
                'email' => 'gold@example.com',
                'type' => 'VENDOR',
                'country_id'=>$china->id,
                'city_id'=>$chongqing->id,
            ],
            [
                'company_id' => 1,
                'name' => 'Luke',
                'management_notes' => 'lorem ipsum lorem ipsumlorem ipsum',
                'address' => 'chaklala scheme 3',
                'phone_number' => '78766666666',
                'management_notes' => 'management notes',
                'ntn_number' => '2444444444444',
                'email' => 'luke@example.com',
                'type' => 'VENDOR',
                'country_id'=>$china->id,
                'city_id'=>$shanghai->id,
            ],
        ];

        CustomerAndVendor::insert($vendors);
    }
}
