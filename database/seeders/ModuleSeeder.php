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
           
            // For Admin
            'Taxes',
            'Sub Category',
            'Item',
            'Company',
            'Project',
            'Vendor',
            'Customer',
            'Category',
            'Chart of account',
            'Account category',
            'demographies',

            // Purchases
            'Purchase Requisition',
            'Purchase Order',
            'Purchase Quotation',
            'Purchase Voucher',
            'PV Batch Printing Report',
            'Account Payable Aging Summery Report',

            // Payments
            'Other Payment',
            'Vendor Bank Payment',
            'Vendor Debit Note',
            'Refund Payment',
            'Tax Payment',
            'Bank Transfer Voucher',
            'Bank Reconciliation',

            // Sale
            'Sale Invoice',
            'Sale Credit Note',

            // Bank REceipts
            'Sale Bank Receipt',
            'Sale Other Bank Receipt',

            // Foreign Couurency
            'FC Sale Invoice',
            'FC Customer Receipt',
            'FC Credit Note',

            // Jornal Vouchers
            'Journal Vouchers Chief',
            'Journal Voucher',
            'JV Recurring Entry',
            'Petty Cash Register',

            // Reports
            'Report',
            'Report General Ledger',

            // General Settings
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
