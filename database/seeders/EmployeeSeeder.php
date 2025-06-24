<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $employees = [[
            'company_id' => 1,
            'user_id' => 1,
            'cnic' => '12345-1234567-1',
            'name' => 'Ali Ahmed',
            'email' => 'ali@gmail.com',
        'phone_number' => '1234567890',
                'created_by_id' => 1,
                'updated_by_id' => 1,
            ],
            [
                'company_id' => 1,
                'user_id' => 2,
                'cnic' => '12345-1234567-2',
                'name' => 'Ali Khan',
                'email' => 'khan@gmail.com',
                'phone_number' => '0987654321',
                'created_by_id' => 1,
                'updated_by_id' => 1,
            ]];
        Employee::insert($employees);
    }
}
