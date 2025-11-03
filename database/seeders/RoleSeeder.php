<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view-dashboard',
            'manage-products',
            'manage-stock',
            'manage-sales',
            'manage-orders',
            'manage-customers',
            'manage-finance',
            'manage-reports',
            'manage-users',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        $owner = Role::create(['name' => 'owner']);
        $owner->givePermissionTo([
            'view-dashboard',
            'manage-reports',
            'manage-finance',
        ]);

        $kasir = Role::create(['name' => 'kasir']);
        $kasir->givePermissionTo([
            'view-dashboard',
            'manage-sales',
            'manage-customers',
        ]);
    }
}