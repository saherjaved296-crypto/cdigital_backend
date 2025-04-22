<?php

namespace Database\Seeders;

use App\Models\Tax;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tax::create([
            'company_id' => 1,
            'name' => 'GST',
            'description' => 'General Sales Tax',
            'percentage' => 17,
            'fixed_amount' => null,
            'type' => 'PERCENTAGE',
            'created_by_id' => 1,
            'updated_by_id' => 1,
        ]);
        Tax::create([
            'company_id' => 1,
            'name' => 'Withholding Tax',
            'description' => 'Withholding Tax on Services',
            'percentage' => 10,
            'fixed_amount' => null,
            'type' => 'PERCENTAGE',
            'created_by_id' => 1,
            'updated_by_id' => 1,
        ]);
        Tax::create([
            'company_id' => 1,
            'name' => 'Income Tax',
            'description' => 'Income Tax on Services',
            'percentage' => 15,
            'fixed_amount' => null,
            'type' => 'PERCENTAGE',
            'created_by_id' => 1,
            'updated_by_id' => 1,
        ]);
        Tax::create([
            'company_id' => 1,
            'name' => 'PST KP',
            'description' => '',
            'percentage' => null,
            'fixed_amount' => 1000,
            'type' => 'FIXED_AMOUNT',
            'created_by_id' => 1,
            'updated_by_id' => 1,
        ]);
        Tax::create([
            'company_id' => 1,
            'name' => 'PST Punjab',
            'description' => '',
            'percentage' => null,
            'fixed_amount' => 1000,
            'type' => 'FIXED_AMOUNT',
            'created_by_id' => 1,
            'updated_by_id' => 1,
        ]);
    }
}
