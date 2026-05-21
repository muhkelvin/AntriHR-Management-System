<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Employee;
use App\Models\Company;
use App\Models\Division;
use App\Models\Position;

class UserEmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        $hrDivision = Division::where('name', 'Human Resources')->first();
        $itDivision = Division::where('name', 'Engineering')->first();
        
        $hrDir = Position::where('name', 'HR Director')->first();
        $hrStaff = Position::where('name', 'HR Staff')->first();
        $itManager = Position::where('name', 'Engineering Manager')->first();
        $itStaff = Position::where('name', 'Software Engineer')->first();

        // 1. Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@antrihr.co.id',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);
        $superAdmin->roles()->attach(\App\Models\Role::where('name', 'super_admin')->first()->id, ['model_type' => User::class]);

        Employee::create([
            'user_id' => $superAdmin->id,
            'company_id' => $company->id,
            'division_id' => $hrDivision->id,
            'position_id' => $hrDir->id,
            'nik' => 'EMP-0001',
            'full_name' => 'Super Admin',
            'email' => 'admin@antrihr.co.id',
            'gender' => 'male',
            'join_date' => '2020-01-01',
            'status' => 'active',
        ]);

        // 2. HR Manager
        $hrUser = User::create([
            'name' => 'HR Manager',
            'email' => 'hr@antrihr.co.id',
            'password' => Hash::make('password'),
            'role' => 'hr_manager',
        ]);
        $hrUser->roles()->attach(\App\Models\Role::where('name', 'hr_manager')->first()->id, ['model_type' => User::class]);

        Employee::create([
            'user_id' => $hrUser->id,
            'company_id' => $company->id,
            'division_id' => $hrDivision->id,
            'position_id' => $hrStaff->id,
            'nik' => 'EMP-0002',
            'full_name' => 'Siti HR',
            'email' => 'hr@antrihr.co.id',
            'gender' => 'female',
            'join_date' => '2021-01-01',
            'status' => 'active',
        ]);

        // 3. Manager
        $mgrUser = User::create([
            'name' => 'IT Manager',
            'email' => 'manager@antrihr.co.id',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);
        $mgrUser->roles()->attach(\App\Models\Role::where('name', 'manager')->first()->id, ['model_type' => User::class]);

        $mgrEmployee = Employee::create([
            'user_id' => $mgrUser->id,
            'company_id' => $company->id,
            'division_id' => $itDivision->id,
            'position_id' => $itManager->id,
            'nik' => 'EMP-0003',
            'full_name' => 'Budi Manager',
            'email' => 'manager@antrihr.co.id',
            'gender' => 'male',
            'join_date' => '2021-06-01',
            'status' => 'active',
        ]);
        
        $itDivision->update(['manager_id' => $mgrEmployee->id]);

        // 4. Employees (10)
        for ($i = 1; $i <= 10; $i++) {
            $empUser = User::create([
                'name' => 'Employee ' . $i,
                'email' => "employee{$i}@antrihr.co.id",
                'password' => Hash::make('password'),
                'role' => 'employee',
            ]);
            $empUser->roles()->attach(\App\Models\Role::where('name', 'employee')->first()->id, ['model_type' => User::class]);

            Employee::create([
                'user_id' => $empUser->id,
                'company_id' => $company->id,
                'division_id' => $itDivision->id,
                'position_id' => $itStaff->id,
                'nik' => 'EMP-' . str_pad((string)($i + 3), 4, '0', STR_PAD_LEFT),
                'full_name' => 'Employee Name ' . $i,
                'email' => "employee{$i}@antrihr.co.id",
                'gender' => $i % 2 == 0 ? 'female' : 'male',
                'join_date' => '2022-01-01',
                'status' => 'active',
            ]);
        }
    }
}
