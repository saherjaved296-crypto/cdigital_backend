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
            'tax_types_for_taxes',
        ];

        $mapped_types = array_map(function ($type) {
            return ['name' => $type];
        }, $types);

        Type::insert($mapped_types);

        DB::commit();
    }
}
