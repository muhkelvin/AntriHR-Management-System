<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'super_admin',
            'hr_manager',
            'manager',
            'employee'
        ];

        foreach ($roles as $role) {
            \App\Models\Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }
    }
}
