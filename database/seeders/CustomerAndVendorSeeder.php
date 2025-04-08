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
                'name' => 'John Doe',
                'management_notes' => 'lorem ipsum lorem ipsumlorem ipsum',
                'address' => 'chaklala scheme 3', 
                'telephone_no' => '78766666666',
                'contact_person' => '03023333444',
                'management_notes' => 'management notes',
                'ntn_no' => '4444444444444',
                'designation' => 'Desinger',
                'fax' => 'fax',
                'email' => 'john@example.com',
                'type' => 'CUSTOMER',
                'country_id'=>$Pakistan->id,
                'city_id'=>$islamabad->id,

            ],
            [
                'name' => 'Smith',
                'management_notes' => 'lorem ipsum lorem ipsumlorem ipsum',
                'address' => 'chaklala scheme 3',
                'telephone_no' => '78766666666',
                'contact_person' => '03023333444',
                'management_notes' => 'management notes',
                'ntn_no' => '5443444844444',
                'designation' => 'Developer',
                'fax' => 'fax',
                'email' => 'smith@example.com',
                'type' => 'CUSTOMER',
                'country_id'=>$Pakistan->id,
                'city_id'=>$karachi->id,

            ],
            [
                'name' => 'Bright',
                'management_notes' => 'lorem ipsum lorem ipsumlorem ipsum',
                'address' => 'chaklala scheme 3',
                'telephone_no' => '78766666666',
                'contact_person' => '03023333442',
                'management_notes' => 'management notes',
                'ntn_no' => '2444444444444',
                'designation' => 'Manager',
                'fax' => 'fax',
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
                'name' => 'John Doe',
                'management_notes' => 'lorem ipsum lorem ipsumlorem ipsum',
                'address' => 'chaklala scheme 3',
                'telephone_no' => '78766666666',
                'contact_person' => '03023333444',
                'management_notes' => 'management notes',
                'ntn_no' => '4444444444444',
                'designation' => 'Desinger',
                'fax' => 'fax',
                'email' => 'doe@example.com',
                'type' => 'VENDOR',
                'country_id'=>$china->id,
                'city_id'=>$beijing->id,
            ],
            [
                'name' => 'Mr Gold',
                'management_notes' => 'lorem ipsum lorem ipsumlorem ipsum',
                'address' => 'chaklala scheme 3',
                'telephone_no' => '78766666666',
                'contact_person' => '03023333444',
                'management_notes' => 'management notes',
                'ntn_no' => '5443444844444',
                'designation' => 'Developer',
                'fax' => 'fax',
                'email' => 'gold@example.com',
                'type' => 'VENDOR',
                'country_id'=>$china->id,
                'city_id'=>$chongqing->id,
            ],
            [
                'name' => 'Luke',
                'management_notes' => 'lorem ipsum lorem ipsumlorem ipsum',
                'address' => 'chaklala scheme 3',
                'telephone_no' => '78766666666',
                'contact_person' => '03023333442',
                'management_notes' => 'management notes',
                'ntn_no' => '2444444444444',
                'designation' => 'Manager',
                'fax' => 'fax',
                'email' => 'luke@example.com',
                'type' => 'VENDOR',
                'country_id'=>$china->id,
                'city_id'=>$shanghai->id,
            ],
        ];

        CustomerAndVendor::insert($vendors);
    }
}
