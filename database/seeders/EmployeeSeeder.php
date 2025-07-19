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

        $employees = [
            [
                'company_id'         => 1,
                'user_id'            => 1,
                'refered_by_id'      => null,
                'marital_status_id'  => 1,
                'name'               => 'Naveed Ahmed',
                'father_name'        => 'Ahmed Hussain',
                'employment_number'  => 'EMP001',
                'cnic'               => '12345-1234567-1',
                'email'              => 'ali@gmail.com',
                'phone_number'       => '1234567890',
                'mobile_number'      => '03001234567',
                'gender'             => 'MALE',
                'date_of_birth'      => '1990-01-01',
                'city_of_birth'      => 'Lahore',
                'religion'           => 'Islam',
                'website'            => 'https://aliahmed.com',
                'address'            => '123 Street Name, Lahore',
                'nationality'        => 'Pakistani',
                'passport_number'    => 'AB1234567',
                'ntn_number'         => '1234567-8',
                'dependents'         => 2,
                'next_of_kin'        => 'Salman Ahmed',
                'hobbies'            => 'Reading, Cricket',
                'status'             => 'ACTIVE',
                'with_living_id'     => 1,
                'created_by_id'      => 1,
                'updated_by_id'      => 1,
            ],
            [
                'company_id'         => 1,
                'user_id'            => 2,
                'refered_by_id'      => null,
                'marital_status_id'  => 2,
                'name'               => 'Ali Khan',
                'father_name'        => 'Khan Jan',
                'employment_number'  => 'EMP002',
                'cnic'               => '12345-1234567-2',
                'email'              => 'khan@gmail.com',
                'phone_number'       => '0987654321',
                'mobile_number'      => '03007654321',
                'gender'             => 'MALE',
                'date_of_birth'      => '1988-05-15',
                'city_of_birth'      => 'Karachi',
                'religion'           => 'Islam',
                'website'            => 'https://alikhan.com',
                'address'            => '456 Another St, Karachi',
                'nationality'        => 'Pakistani',
                'passport_number'    => 'CD7654321',
                'ntn_number'         => '7654321-9',
                'dependents'         => 3,
                'next_of_kin'        => 'Arsalan Khan',
                'hobbies'            => 'Football, Reading',
                'status'             => 'ACTIVE',
                'with_living_id'     => 2,
                'created_by_id'      => 1,
                'updated_by_id'      => 1,
            ],
        ];

        Employee::insert($employees);
    }
}
