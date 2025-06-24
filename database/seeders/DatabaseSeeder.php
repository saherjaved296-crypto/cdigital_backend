<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use App\Models\Company;
use App\Models\Employee;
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
            AccountCategorySeeder::class,
            ChartOfAccountSeeder::class,
            TaxSeeder::class,
            ItemSeeder::class,
            CustomerAndVendorSeeder::class,
            DemographySeeder::class,
            RequisitionTypeSeeder::class,
            ProjectSeeder::class,
            FocalPersonSeeder::class,
            ProjectSiteSeeder::class,
            ProjectBoqSeeder::class,
            EmployeeSeeder::class,
            // PurchaseRequisitionSeeder::class,
            
        ]);
    }
}
