<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSiteSeeder extends Seeder
{
    public function run()
    {
        DB::table('sites')->insert(
            [
  [
    'id' => 1,
    'name' => 'Kashmir',
    'description' => 'Kashmir',
    'project_id' => 1,
    'created_by_id' => NULL,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => NULL,
    'updated_at' => NULL,
  ],
  [
    'id' => 2,
    'name' => 'Islamabad',
    'description' => 'Islamabad',
    'project_id' => 1,
    'created_by_id' => NULL,
    'updated_by_id' => NULL,
    'deleted_at' => NULL,
    'created_at' => NULL,
    'updated_at' => NULL,
  ],
  [
    'id' => 3,
    'name' => 'Rawalpindi',
    'description' => 'Rawalpindi',
    'project_id' => 4,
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
