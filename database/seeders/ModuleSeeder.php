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
           
            'Item',
            'Company',
            'Project',
            'Vendor',
            'Customer',
            'Category',
            'Chart of account',
            'Account category',

            'Purchase Requisition',
            'Purchase Order',
            'Purchase Quotation',
            'Purchase Voucher',
            'Other Payment',
            'Vendor Bank Payment',
            'Vendor Debit Note',
            'Refund Payment',
            'Tax Payment',
            'Bank Transfer Voucher',
            'Sale Invoice',
            'Sale Credit Note',
            'Sale Bank Receipt',
            'Sale Other Bank Receipt',
            'FC Sale Invoice',
            'FC Customer Receipt',
            'FC Credit Note',
            'Journal Vouchers Chief',
            'Journal Voucher',
            'JV Recurring Entry',

            'Petty Cash Register',
            'User',
            'Role',
            'General Setting',
            'Type',
            
            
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
