<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\BpjsSetting;

class BpjsSettingSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();

        BpjsSetting::create([
            'company_id' => $company->id,
            'health_company_percent' => 4.00,
            'health_employee_percent' => 1.00,
            'health_max_salary' => 12000000,
            'jht_company_percent' => 3.70,
            'jht_employee_percent' => 2.00,
            'jp_company_percent' => 2.00,
            'jp_employee_percent' => 1.00,
            'jp_max_salary' => 10042300,
            'jkk_percent' => 0.24,
            'jkm_percent' => 0.30,
            'effective_date' => '2024-01-01',
        ]);
    }
}
