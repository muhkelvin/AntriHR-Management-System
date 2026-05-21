<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\SalaryComponent;

class SalaryComponentSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();

        $components = [
            ['name' => 'Tunjangan Transportasi', 'code' => 'T_TRANS', 'type' => 'fixed_allowance', 'tax' => true],
            ['name' => 'Tunjangan Makan', 'code' => 'T_MEAL', 'type' => 'fixed_allowance', 'tax' => true],
            ['name' => 'Tunjangan Jabatan', 'code' => 'T_POS', 'type' => 'fixed_allowance', 'tax' => true],
            ['name' => 'Bonus', 'code' => 'BNS', 'type' => 'variable_allowance', 'tax' => true],
            ['name' => 'Lembur', 'code' => 'OT', 'type' => 'variable_allowance', 'tax' => true],
            ['name' => 'Potongan Keterlambatan', 'code' => 'D_LATE', 'type' => 'deduction', 'tax' => false],
            ['name' => 'Potongan Absen', 'code' => 'D_ABS', 'type' => 'deduction', 'tax' => false],
            ['name' => 'Kasbon', 'code' => 'D_LOAN', 'type' => 'deduction', 'tax' => false],
        ];

        foreach ($components as $c) {
            SalaryComponent::create([
                'company_id' => $company->id,
                'name' => $c['name'],
                'code' => $c['code'],
                'type' => $c['type'],
                'is_taxable' => $c['tax'],
                'is_active' => true,
            ]);
        }
    }
}
