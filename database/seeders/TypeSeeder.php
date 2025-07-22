<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::beginTransaction();

        $types = [
            'govt_departments',
            'units',
            'requisition_types',
            'financial_years',
            'client_type',
            'tax_types',
            'payment_terms',
            'asset_class',
            'asset_location',
            'departments',
            'vehicle_model',
            'vehicle_type',
            'vehicle_make',
            'marital_status',
            'living_with',
            'deficiency',
            'illness',
            'job_title',
            'education_level',
            'frequancy',
        ];

        $mapped_types = array_map(function ($type) {
            return ['name' => $type];
        }, $types);

        Type::insert($mapped_types);

        DB::commit();
    }
}
