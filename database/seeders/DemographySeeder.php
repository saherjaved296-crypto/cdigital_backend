<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Demography;

class DemographySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $india = Demography::create([
            'name' => 'India',
            'type' => 'COUNTRY',
            'parent_id' => null,
        ]);
        $usa = Demography::create([
            'name' => 'USA',
            'type' => 'COUNTRY',
            'parent_id' => null,
        ]);

        $demography = [
            [
                'name' => 'New Delhi',
                'type' => 'CITY',
                'parent_id' =>  $india->id, 
            ],
            [
                'name' => 'Mumbai',
                'type' => 'CITY',
                'parent_id' =>  $india->id, 
            ],
            [
               'name' => 'Kolkata',
                'type' => 'CITY',
                'parent_id' => $india->id, 
            ],
            [
                'name' => 'Washington',
                'type' => 'CITY',
                'parent_id' =>  $usa->id, 
            ],
            [
                'name' => 'New York',
                'type' => 'CITY',
                'parent_id' =>  $usa->id, 
            ],
            [
               'name' => 'New Jersy',
                'type' => 'CITY',
                'parent_id' =>  $usa->id, 
            ],
        ];

        CustomerAndVendor::insert($demography);
    }
}
