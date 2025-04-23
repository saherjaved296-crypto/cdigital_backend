<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use App\Models\Company;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            ModuleSeeder::class,
            CompanySeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            PermissionSeeder::class,
            TypeSeeder::class,
            TypeItemSeeder::class,
            CategorySeeder::class,
            TaxSeeder::class,
            ChartOfAccountSeeder::class,
            AccountCategorySeeder::class,
            // ItemSeeder::class,
            CustomerAndVendorSeeder::class,
            // ProjectSeeder::class,
            DemographySeeder::class,
            RequisitionTypeSeeder::class,
            // PurchaseRequisitionSeeder::class,
            
        ]);
    }
}
