<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cached permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define Permissions (name => description)
        $permissions = [
            'view-dashboard'        => 'View Dashboard',
            'edit-dashboard'        => 'Edit Dashboard Settings',
            'view-users'            => 'View Users',
            'edit-users'            => 'Edit Users',
            'delete-users'          => 'Delete Users',
            'manage-roles'          => 'Manage Roles',
            'view-doctors'          => 'View Doctors',
            'edit-doctors'          => 'Edit Doctors',
            'delete-doctors'        => 'Delete Doctors',
            'view-mothers'          => 'View Mothers',
            'edit-mothers'          => 'Edit Mothers',
            'delete-mothers'        => 'Delete Mothers',
            'view-notifications'    => 'View Notifications',
            'edit-notifications'    => 'Edit Notifications',
            'delete-notifications'  => 'Delete Notifications',
            'view-media'            => 'View Media',
            'view-videos'           => 'View Videos',
            'manage-videos'         => 'Manage Videos',
            'view-media-content'    => 'View Media Content',
            'view-app-settings'     => 'View App Settings',
            'edit-app-settings'     => 'Edit App Settings',
            'view-profile'          => 'View Profile',
            'edit-profile'          => 'Edit Profile',
            'edit-security'         => 'Edit Security Settings',
            'view-baby-management'  => 'View Baby Management',
            'community-support'     => 'Community & Support',
            'view-community-posts'  => 'View Community Posts',
            'create-community-posts'=> 'Create Community Posts',
            'edit-community-posts'  => 'Edit Community Posts',
            'delete-community-posts'=> 'Delete Community Posts',
            'approve-community-posts'=> 'Approve Community Posts',
            'decline-community-posts'=> 'Decline Community Posts',
            'view-post-topics'      => 'View Post Topics',
            'create-post-topics'    => 'Create Post Topics',
            'edit-post-topics'      => 'Edit Post Topics',
            'delete-post-topics'    => 'Delete Post Topics',
            'view-help-desk'        => 'View Help Desk',
            'create-help-desk'      => 'Create Help Desk',
            'edit-help-desk'        => 'Edit Help Desk',
            'delete-help-desk'      => 'Delete Help Desk',
            'reply-help-desk'       => 'Reply to Help Desk',
            'content-management'    => 'Content Management',
        ];

        // Multiple guards
        $guards = ['superadmin', 'admin', 'doctor', 'mother'];

        // Create or Update Permissions for all guards
        foreach ($permissions as $name => $description) {
            foreach ($guards as $guard) {
                Permission::updateOrCreate(
                    ['name' => $name, 'guard_name' => $guard],
                    ['description' => $description, 'guard_name' => $guard]
                );
            }
        }
    }
}
