<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ✅ Call Role Seeder
        $this->call(RolesTableSeeder::class);
        // ✅ Call Permission Seeder
        $this->call(PermissionSeeder::class);
        // ✅ Call Admin Seeder
        $this->call(SuperAdminSeeder::class);
        // ✅ Call Role-Permission Seeder
        $this->call(RolePermissionSeeder::class);
    }
}
