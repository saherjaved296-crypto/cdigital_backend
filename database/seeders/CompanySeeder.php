<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\GlobalSetting;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::create([
            "name"=> "CDigital",
            'code' => 'CDG',
            'email'=>"cdigital@gmail.com",
            'address'=>'Chaklala Scheme 3',
            'description' => 'CDigital is a software development company',
            'status' => 'ACTIVE',
        ]);

        GlobalSetting::create([
            'company_id'=>$company->id,
            'budget_max_entery_level' => 4
        ]);
    }
}
