<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChartOfAccountSeeder extends Seeder
{
    public function run()
    {
        $types = DB::table('types')->where('parent_id',1)->pluck('id')->toArray();
        $natures = DB::table('types')->where('parent_id',2)->pluck('id')->toArray();
        $companies = DB::table('companies')->pluck('id')->toArray();

        $accounts = [];

        for ($i = 1; $i <= 20; $i++) {
            $accounts[] = [
                'name' => 'Account ' . $i,
                'code' => strtoupper(Str::random(5)),
                'type_id' => $types ? $types[array_rand($types)] : null,
                'nature_id' => $natures ? $natures[array_rand($natures)] : null,
                'link_with' => $types ? $types[array_rand($types)] : null,
                'company_id' => $companies ? $companies[array_rand($companies)] : null,
                'credit_days' => rand(15, 90),
                'open_item' => ['YES', 'NO'][array_rand(['YES', 'NO'])],
                'active' => ['YES', 'NO'][array_rand(['YES', 'NO'])],
                'allow_negative_balance' => ['YES', 'NO'][array_rand(['YES', 'NO'])],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('chart_of_accounts')->insert($accounts);
    }
}
