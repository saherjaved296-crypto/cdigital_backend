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
        Type::truncate();
        Schema::enableForeignKeyConstraints();
        DB::beginTransaction();

       

        $types = [
            'account_types',
            'account_nature',
            'unit',
        ];

        $sub_types = [
            [
                'parent_id' => 1, // For 'status'
                'types' => [
                    ['name' => 'Assets', 'order' => 1],
                    ['name' => 'Liabilities', 'order' => 2],
                    ['name' => 'Income', 'order' => 3],
                    ['name' => 'Equity', 'order' => 5],
                    ['name' => 'Expense', 'order' => 4],
                ],
            ],
            [
                'parent_id' => 2, // For 'stock_status'
                'types' => [
                    ['name' => 'Group', 'order' => 1],
                    ['name' => 'Detail', 'order' => 2],
                ],
            ],
            [
                'parent_id' => 3, // For 'stock_status'
                'types' => [
                    ['name' => 'Kilogram', 'order' => 1],
                    ['name' => 'Gram', 'order' => 2],
                    ['name' => 'Liter', 'order' => 3],
                    ['name' => 'Milliliter', 'order' => 4],
                    ['name' => 'Meter', 'order' => 5],
                    ['name' => 'Centimeter', 'order' => 6],
                    ['name' => 'Piece', 'order' => 7],
                    ['name' => 'Box', 'order' => 8],
                    ['name' => 'Pack', 'order' => 9],
                    ['name' => 'Dozen', 'order' => 10],
                ],
            ],
            
        ];

        foreach ($types as $type) {
            Type::create([
                'name' => $type,
            ]);
        }

        foreach ($sub_types as $subType) {
            $type_array = [];
            foreach ($subType['types'] as $type) {
                array_push($type_array, [
                    'name' => $type['name'],
                    'parent_id' => $subType['parent_id'],
                    'order' => $type['order'],
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
            Type::insert($type_array);
        }

        DB::commit();
    }
}
