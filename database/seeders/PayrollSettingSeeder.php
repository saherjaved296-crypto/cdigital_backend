<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\PayrollSetting;
use Illuminate\Database\Seeder;

class PayrollSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company_id = Company::find(1)?->id;
        if ($company_id) {
            $data = [
                ['key' => 'allowances', 'label' => 'Allowances', 'type' => 'DEBIT', 'company_id' => $company_id, 'chart_of_account_id' => null],
                ['key' => 'contributions', 'label' => 'Contributions', 'type' => 'CREDIT', 'company_id' => $company_id, 'chart_of_account_id' => null],
                ['key' => 'deductions', 'label' => 'Deductions', 'type' => 'CREDIT', 'company_id' => $company_id, 'chart_of_account_id' => null],
            ];
            foreach ($data as $setting) {
                PayrollSetting::create($setting);
            }
        }

    }
}
