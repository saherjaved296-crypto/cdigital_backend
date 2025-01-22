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
            'User',
            'Role',
            'Company',
            'Project',
            'Type',
            'Journal',
            'Ledger',

        ];
        // Create an instance of Faker
        // $faker = Faker::create();

        // Generate fake module names
        // $modules = [];
        // for ($i = 0; $i < 1000; $i++) { // Adjust the count as needed
        //     $modules[] = $faker->unique()->words(2, true); // Two random words combined
        // }

        foreach ($modules as $module) {
            Module::create([
                'name' => $module,
                'slug' => Str::slug($module),
            ]);
        }
    }
}
