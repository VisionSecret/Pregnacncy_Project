<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Clear permission cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ✅ Fetch roles with correct guard_name
        $superadmin = Role::where('name', 'superadmin')->where('guard_name', 'superadmin')->first();
        $admin      = Role::where('name', 'admin')->where('guard_name', 'admin')->first();
        $doctor     = Role::where('name', 'doctor')->where('guard_name', 'doctor')->first();
        $mother     = Role::where('name', 'mother')->where('guard_name', 'mother')->first();
        $editor     = Role::where('name', 'editor')->where('guard_name', 'admin')->first();
        $moderator  = Role::where('name', 'moderator')->where('guard_name', 'admin')->first();

        // 🔹 SuperAdmin → all permissions
        if ($superadmin) {
            $superadmin->syncPermissions(Permission::pluck('name')->toArray());
        }

        // 🔹 Admin → selected permissions
        if ($admin) {
            $admin->syncPermissions([
                'view-dashboard', 'edit-dashboard',
                'view-users', 'edit-users', 'delete-users',
                'view-doctors', 'edit-doctors', 'delete-doctors',
                'view-mothers', 'edit-mothers', 'delete-mothers',
                'view-notifications', 'edit-notifications', 'delete-notifications',
                'view-app-settings', 'edit-app-settings',
                'view-profile', 'edit-profile', 'edit-security',
                'view-baby-management',
                'view-community-posts', 'create-community-posts', 'edit-community-posts',
                'delete-community-posts', 'approve-community-posts', 'decline-community-posts',
                'view-post-topics', 'create-post-topics', 'edit-post-topics', 'delete-post-topics',
                'view-help-desk', 'create-help-desk', 'edit-help-desk', 'delete-help-desk', 'reply-help-desk',
                'content-management',
            ]);
        }

        // 🔹 Doctor → medical area only
        if ($doctor) {
            $doctor->syncPermissions([
                'view-profile', 'edit-profile',
                'view-mothers',
                'view-baby-management',
                'reply-help-desk',
            ]);
        }

        // 🔹 Mother/User → limited features
        if ($mother) {
            $mother->syncPermissions([
                'view-profile', 'edit-profile',
                'view-baby-management',
                'view-community-posts', 'create-community-posts',
            ]);
        }

        // 🔹 Editor → content permissions
        if ($editor) {
            $editor->syncPermissions([
                'content-management',
                'view-media', 'view-videos', 'manage-videos',
                'view-media-content',
                'view-baby-management',
            ]);
        }

        // 🔹 Moderator → community control
        if ($moderator) {
            $moderator->syncPermissions([
                'view-notifications', 'edit-notifications', 'delete-notifications',
                'view-mothers',
                'view-community-posts', 'create-community-posts', 'edit-community-posts',
                'delete-community-posts', 'approve-community-posts', 'decline-community-posts',
                'view-help-desk', 'reply-help-desk',
            ]);
        }
    }
}
