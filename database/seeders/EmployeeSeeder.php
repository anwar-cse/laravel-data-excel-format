<?php

namespace Database\Seeders;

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
            ['name' => 'Airi Satou', 'position' => 'Accountant', 'office' => 'Tokyo', 'age' => 33, 'start_date' => '2008-11-28', 'salary' => 162700],
            ['name' => 'Ashton Cox', 'position' => 'Junior Technical Author', 'office' => 'San Francisco', 'age' => 66, 'start_date' => '2009-01-12', 'salary' => 86000],
            ['name' => 'Brielle Williamson', 'position' => 'Integration Specialist', 'office' => 'New York', 'age' => 61, 'start_date' => '2012-12-02', 'salary' => 372000],
            ['name' => 'Cedric Kelly', 'position' => 'Senior Javascript Developer', 'office' => 'Edinburgh', 'age' => 22, 'start_date' => '2012-03-29', 'salary' => 433060],
            ['name' => 'Charde Marshall', 'position' => 'Regional Director', 'office' => 'San Francisco', 'age' => 36, 'start_date' => '2008-10-16', 'salary' => 470600],
            ['name' => 'Colleen Hurst', 'position' => 'Javascript Developer', 'office' => 'San Francisco', 'age' => 39, 'start_date' => '2009-09-15', 'salary' => 205500],
            ['name' => 'Garrett Winters', 'position' => 'Accountant', 'office' => 'Tokyo', 'age' => 63, 'start_date' => '2011-07-25', 'salary' => 170750],
            ['name' => 'Haley Kennedy', 'position' => 'Senior Marketing Designer', 'office' => 'London', 'age' => 43, 'start_date' => '2012-12-18', 'salary' => 313500],
            ['name' => 'Herrod Chandler', 'position' => 'Sales Assistant', 'office' => 'San Francisco', 'age' => 59, 'start_date' => '2012-08-06', 'salary' => 137500],
            ['name' => 'Jena Gaines', 'position' => 'Office Manager', 'office' => 'London', 'age' => 30, 'start_date' => '2008-12-19', 'salary' => 90560],
            ['name' => 'Michael Silva', 'position' => 'Marketing Designer', 'office' => 'London', 'age' => 66, 'start_date' => '2012-11-27', 'salary' => 198500],
            ['name' => 'Paul Byrd', 'position' => 'Chief Financial Officer', 'office' => 'New York', 'age' => 64, 'start_date' => '2010-06-09', 'salary' => 725000],
            ['name' => 'Rhona Davidson', 'position' => 'Integration Specialist', 'office' => 'Tokyo', 'age' => 55, 'start_date' => '2010-10-14', 'salary' => 327900],
            ['name' => 'Sonya Frost', 'position' => 'Software Engineer', 'office' => 'Edinburgh', 'age' => 23, 'start_date' => '2008-12-13', 'salary' => 103600],
        ];

        foreach ($employees as $employee) {
            \App\Models\Employee::create($employee);
        }
    }
}
