<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FocalPersonSeeder extends Seeder
{
    public function run()
    {
        DB::table('focal_persions')->insert(
            [
  [
    'id' => 1,
    'project_id' => 1,
    'name' => 'Ali',
    'designation' => 'Developer',
    'email' => 'ali@gmail.com',
    'contact' => '0344 444 4444',
    'mailing_address' => NULL,
    'office_phone' => NULL,
    'created_by_id' => NULL,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => NULL,
    'updated_at' => NULL,
  ],
  [
    'id' => 2,
    'project_id' => 4,
    'name' => 'khan',
    'designation' => 'project Manager',
    'email' => 'khan@gmail.com',
    'contact' => '0333 333 3333',
    'mailing_address' => NULL,
    'office_phone' => NULL,
    'created_by_id' => NULL,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => NULL,
    'updated_at' => NULL,
  ],
]
        );
    }
}
