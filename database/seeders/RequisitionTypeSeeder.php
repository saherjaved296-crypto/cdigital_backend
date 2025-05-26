<?php

namespace Database\Seeders;

use App\Models\RequisitionType;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RequisitionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RequisitionType::create([
            'name' => "Project BOQs",
            'type' => 'VBP'
        ]);
        RequisitionType::create([
            'name' => "Project Others",
            'type' => 'OBP'
        ]);
        RequisitionType::create([
            'name' => "Vendor Project Others",
            'type' => 'VBP'
        ]);
        RequisitionType::create([
            'name' => "Vendor Others",
            'type' => 'VBP'
        ]);
        RequisitionType::create([
            'name' => "Others",
            'type' => 'OBP'
        ]);
    }
}
