<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Division;
use App\Models\Position;

class DivisionPositionSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();

        $divisions = [
            'Human Resources' => [
                ['name' => 'HR Director', 'level' => 'director', 'min' => 20000000, 'max' => 30000000],
                ['name' => 'HR Manager', 'level' => 'manager', 'min' => 15000000, 'max' => 25000000],
                ['name' => 'HR Staff', 'level' => 'staff', 'min' => 6000000, 'max' => 10000000],
            ],
            'Finance' => [
                ['name' => 'Finance Director', 'level' => 'director', 'min' => 20000000, 'max' => 30000000],
                ['name' => 'Finance Manager', 'level' => 'manager', 'min' => 15000000, 'max' => 25000000],
                ['name' => 'Finance Staff', 'level' => 'staff', 'min' => 6000000, 'max' => 10000000],
            ],
            'Engineering' => [
                ['name' => 'CTO', 'level' => 'director', 'min' => 30000000, 'max' => 50000000],
                ['name' => 'Engineering Manager', 'level' => 'manager', 'min' => 20000000, 'max' => 35000000],
                ['name' => 'Software Engineer', 'level' => 'staff', 'min' => 8000000, 'max' => 20000000],
            ],
            'Marketing' => [
                ['name' => 'Marketing Director', 'level' => 'director', 'min' => 20000000, 'max' => 30000000],
                ['name' => 'Marketing Manager', 'level' => 'manager', 'min' => 12000000, 'max' => 20000000],
                ['name' => 'Marketing Staff', 'level' => 'staff', 'min' => 5000000, 'max' => 8000000],
            ],
            'Operations' => [
                ['name' => 'Operations Director', 'level' => 'director', 'min' => 18000000, 'max' => 25000000],
                ['name' => 'Operations Manager', 'level' => 'manager', 'min' => 10000000, 'max' => 18000000],
                ['name' => 'Operations Staff', 'level' => 'staff', 'min' => 5000000, 'max' => 8000000],
            ],
        ];

        foreach ($divisions as $divName => $positions) {
            $division = Division::create([
                'company_id' => $company->id,
                'name' => $divName,
            ]);

            foreach ($positions as $pos) {
                Position::create([
                    'company_id' => $company->id,
                    'division_id' => $division->id,
                    'name' => $pos['name'],
                    'level' => $pos['level'],
                    'base_salary_min' => $pos['min'],
                    'base_salary_max' => $pos['max'],
                ]);
            }
        }
    }
}
