<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Faker\Factory as Faker;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $modules = [
            'Dashboard',
            'User',
            'Role',
            'Company',
            'Project',
            'Type',
            'Journal',
            'Ledger',
        ];

        $modules_array = [];
        foreach ($modules as $module) {
            array_push($modules_array, [
                'name' => $module,
                'slug' => Str::slug($module),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Module::insert($modules_array);
    }
}
