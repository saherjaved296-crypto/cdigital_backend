<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaxSeeder extends Seeder
{
    public function run()
    {
        DB::table('taxes')->insert(
            [
  [
    'id' => 1,
    'company_id' => 1,
    'company_tax_account_id' => 36,
    'name' => 'GST',
    'description' => 'General Sales Tax',
    'is_withholding' => 0,
    'percentage' => '17.00',
    'fixed_amount' => NULL,
    'type' => 'PERCENTAGE',
    'from_date' => '2025-05-08',
    'to_date' => '2025-05-08',
    'status' => 'ACTIVE',
    'created_by_id' => 1,
    'updated_by_id' => 2,
    'deleted_at' => NULL,
    'created_at' => '2025-05-08 09:35:44',
    'updated_at' => '2025-05-08 09:41:34',
  ],
  [
    'id' => 2,
    'company_id' => 1,
    'company_tax_account_id' => 34,
    'name' => 'Withholding Tax',
    'description' => 'Withholding Tax',
    'is_withholding' => 1,
    'percentage' => '10.00',
    'fixed_amount' => NULL,
    'type' => 'PERCENTAGE',
    'from_date' => '2025-05-08',
    'to_date' => '2025-05-08',
    'status' => 'ACTIVE',
    'created_by_id' => 1,
    'updated_by_id' => 2,
    'deleted_at' => NULL,
    'created_at' => '2025-05-08 09:35:44',
    'updated_at' => '2025-05-08 09:38:24',
  ],
  [
    'id' => 3,
    'company_id' => 1,
    'company_tax_account_id' => 37,
    'name' => 'PST KP',
    'description' => NULL,
    'is_withholding' => 0,
    'percentage' => '17.00',
    'fixed_amount' => NULL,
    'type' => 'PERCENTAGE',
    'from_date' => '2025-05-08',
    'to_date' => '2025-05-08',
    'status' => 'ACTIVE',
    'created_by_id' => 1,
    'updated_by_id' => 2,
    'deleted_at' => NULL,
    'created_at' => '2025-05-08 09:35:44',
    'updated_at' => '2025-05-08 09:41:49',
  ],
  [
    'id' => 4,
    'company_id' => 1,
    'company_tax_account_id' => 38,
    'name' => 'PST Punjab',
    'description' => NULL,
    'is_withholding' => 0,
    'percentage' => '17.00',
    'fixed_amount' => NULL,
    'type' => 'PERCENTAGE',
    'from_date' => '2025-05-08',
    'to_date' => '2025-05-08',
    'status' => 'ACTIVE',
    'created_by_id' => 1,
    'updated_by_id' => 2,
    'deleted_at' => NULL,
    'created_at' => '2025-05-08 09:35:44',
    'updated_at' => '2025-05-08 09:42:00',
  ],
  [
    'id' => 5,
    'company_id' => 1,
    'company_tax_account_id' => 39,
    'name' => 'PST Sindh',
    'description' => NULL,
    'is_withholding' => 0,
    'percentage' => '10.00',
    'fixed_amount' => NULL,
    'type' => 'PERCENTAGE',
    'from_date' => '2025-05-08',
    'to_date' => '2025-05-08',
    'status' => 'ACTIVE',
    'created_by_id' => 2,
    'updated_by_id' => 2,
    'deleted_at' => NULL,
    'created_at' => '2025-05-08 09:42:35',
    'updated_at' => '2025-05-08 09:42:35',
  ],
]
        );
    }
}
