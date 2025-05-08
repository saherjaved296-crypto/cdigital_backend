<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountCategorySeeder extends Seeder
{
    public function run()
    {
        DB::table('account_categories')->insert(
            [
  [
    'id' => 1,
    'company_id' => 1,
    'name' => 'Other Sale',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 10:49:58',
    'updated_at' => '2025-04-23 10:50:19',
  ],

  [
    'id' => 4,
    'company_id' => 1,
    'name' => 'Petty Cash',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:02:21',
    'updated_at' => '2025-04-23 11:02:59',
  ],
  [
    'id' => 5,
    'company_id' => 1,
    
    'name' => 'Admin Expense',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:06:56',
    'updated_at' => '2025-04-23 11:06:56',
  ],
  [
    'id' => 6,
    'company_id' => 1,
    
    'name' => 'Assets',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:07:08',
    'updated_at' => '2025-04-23 11:07:08',
  ],
  [
    'id' => 7,
    'company_id' => 1,
    
    'name' => 'Assets PL',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:07:49',
    'updated_at' => '2025-04-23 11:07:49',
  ],
  [
    'id' => 8,
    'company_id' => 1,
    
    'name' => 'Assets Sale',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:08:03',
    'updated_at' => '2025-04-23 11:08:03',
  ],
  [
    'id' => 9,
    'company_id' => 1,
    
    'name' => 'Bank Charges',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:08:27',
    'updated_at' => '2025-04-23 11:08:27',
  ],
  [
    'id' => 10,
    'company_id' => 1,
    
    'name' => 'Commission',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:08:55',
    'updated_at' => '2025-04-23 11:08:55',
  ],
  [
    'id' => 11,
    'company_id' => 1,
    
    'name' => 'Cumputer Mant',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:09:25',
    'updated_at' => '2025-04-23 11:09:25',
  ],
  [
    'id' => 12,
    'company_id' => 1,
    
    'name' => 'Cost of Sale',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:09:36',
    'updated_at' => '2025-04-23 11:09:36',
  ],
  [
    'id' => 13,
    'company_id' => 1,
    
    'name' => 'Credit Cost',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:09:58',
    'updated_at' => '2025-04-23 11:09:58',
  ],
  [
    'id' => 14,
    'company_id' => 1,
    
    'name' => 'Curr Exchange',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:10:16',
    'updated_at' => '2025-04-23 11:10:16',
  ],
  [
    'id' => 15,
    'company_id' => 1,
    
    'name' => 'Discount',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:10:53',
    'updated_at' => '2025-04-23 11:10:53',
  ],
  [
    'id' => 16,
    'company_id' => 1,
    
    'name' => 'ED Cess',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:11:09',
    'updated_at' => '2025-04-23 11:11:09',
  ],
  [
    'id' => 17,
    'company_id' => 1,
    
    'name' => 'FGH',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:11:19',
    'updated_at' => '2025-04-23 11:11:19',
  ],
  [
    'id' => 18,
    'company_id' => 1,
    
    'name' => 'Group Sale',
    'code' => NULL,
    'description' => NULL,
    'created_by_id' => 2,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => '2025-04-23 11:11:33',
    'updated_at' => '2025-04-23 11:11:33',
  ],
]
        );
    }
}
