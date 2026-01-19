<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OprAgreementModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $modules = [
            // General Settings
            'Asset',
            'Disposal',
            'Depriciation',
            'Asset Report',

            'Operating Agreement',
            'Rental Expense Voucher',
            'Rental Bank Payment Voucher',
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
