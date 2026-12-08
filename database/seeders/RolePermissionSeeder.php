<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'moderation.access',
            'organization.verify',
            'campaign.verify',
            'impact.verify',
            'disbursement.manage',
            'campaign.create',
            'story.publish',
            'impact.submit',
            'disbursement.request',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $admin = Role::findOrCreate('admin', 'web');
        $volunteer = Role::findOrCreate('relawan', 'web');
        $donor = Role::findOrCreate('donatur', 'web');

        $admin->syncPermissions($permissions);

        $volunteer->syncPermissions([
            'campaign.create',
            'story.publish',
            'impact.submit',
            'disbursement.request',
        ]);

        $donor->syncPermissions([]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
