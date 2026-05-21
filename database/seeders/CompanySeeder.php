<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Office;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::create([
            'name' => 'PT AntriHR Teknologi Indonesia',
            'address' => 'Jl. Jend. Sudirman No. Kav 21, Jakarta Selatan',
            'phone' => '021-12345678',
            'email' => 'contact@antrihr.co.id',
            'npwp' => '01.234.567.8-091.000',
            'website' => 'https://antrihr.co.id',
        ]);

        Office::create([
            'company_id' => $company->id,
            'name' => 'Headquarters',
            'address' => 'Jl. Jend. Sudirman No. Kav 21, Jakarta Selatan',
            'latitude' => -6.2215,
            'longitude' => 106.8196,
            'radius_meters' => 100,
        ]);
    }
}
