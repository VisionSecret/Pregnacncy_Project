<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\SuperAdmin;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superadmin = SuperAdmin::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'username'            => 'superadmin',
                'first_name'          => 'Super',
                'last_name'           => 'Admin',
                'age'                 => 21,
                'dob'                 => '2004-12-12',
                'gender'              => 'male',
                'phone'               => '03083293044',
                'status'              => 'active',
                'is_active'           => 1,
                'password'            => Hash::make('fakedeveloper'),
                'language'            => 'en',
                'country'             => 'Pakistan',
                'user_type'           => 'super_admin',
                'is_email_confirmed'  => 1,
                'is_profile_complete' => 1,
            ]
        );

        $role = Role::firstOrCreate(
            ['name' => 'superadmin', 'guard_name' => 'superadmin'], // 👈 yahan sahi guard_name
            ['description' => 'Full system access with all permissions']
        );

        if (!$superadmin->hasRole('superadmin')) {
            $superadmin->assignRole($role);
        }
    }
}
