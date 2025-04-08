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
            'name' => "Project",
            'is_project' => 1
        ]);
        RequisitionType::create([
            'name' => "Other",
        ]);
    }
}
