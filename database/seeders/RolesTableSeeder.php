<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesTableSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name'        => 'superadmin',
                'guard_name'  => 'superadmin',
                'description' => 'Full system access with all permissions',
            ],
            [
                'name'        => 'admin',
                'guard_name'  => 'admin',
                'description' => 'Most system access except critical settings',
            ],
            [
                'name'        => 'doctor',
                'guard_name'  => 'doctor',
                'description' => 'Doctor level access',
            ],
            [
                'name'        => 'mother',
                'guard_name'  => 'mother',
                'description' => 'Mother/User access for app usage',
            ],
            [
                'name'        => 'editor',
                'guard_name'  => 'admin',
                'description' => 'Can manage content and media',
            ],
            [
                'name'        => 'moderator',
                'guard_name'  => 'admin',
                'description' => 'Can manage comments and user interactions',
            ],
        ];

        foreach ($roles as $r) {
            Role::updateOrCreate(
                ['name' => $r['name'], 'guard_name' => $r['guard_name']],
                ['description' => $r['description']]
            );
        }
    }
}
