<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\LeaveType;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();

        $types = [
            ['name' => 'Cuti Tahunan', 'code' => 'annual', 'days' => 12, 'paid' => true, 'doc' => false],
            ['name' => 'Cuti Sakit', 'code' => 'sick', 'days' => 14, 'paid' => true, 'doc' => true],
            ['name' => 'Cuti Melahirkan', 'code' => 'maternity', 'days' => 90, 'paid' => true, 'doc' => true],
            ['name' => 'Cuti Menikah', 'code' => 'marriage', 'days' => 3, 'paid' => true, 'doc' => true],
            ['name' => 'Cuti Darurat', 'code' => 'emergency', 'days' => 3, 'paid' => true, 'doc' => false],
        ];

        foreach ($types as $t) {
            LeaveType::create([
                'company_id' => $company->id,
                'name' => $t['name'],
                'code' => $t['code'],
                'max_days_per_year' => $t['days'],
                'is_paid' => $t['paid'],
                'requires_document' => $t['doc'],
            ]);
        }
    }
}
