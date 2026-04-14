<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'prescriptions.view',
            'prescriptions.manage',
            'inventory.view',
            'inventory.manage',
            'patients.view',
            'patients.manage',
            'reports.view',
            'reports.generate',
            'users.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $pharmacist = Role::firstOrCreate(['name' => 'Pharmacist', 'guard_name' => 'web']);
        $inventoryManager = Role::firstOrCreate(['name' => 'Inventory Manager', 'guard_name' => 'web']);
        $analyst = Role::firstOrCreate(['name' => 'Analyst', 'guard_name' => 'web']);

        $admin->syncPermissions($permissions);

        $pharmacist->syncPermissions([
            'dashboard.view',
            'prescriptions.view',
            'prescriptions.manage',
            'patients.view',
            'patients.manage',
            'inventory.view',
            'reports.view',
        ]);

        $inventoryManager->syncPermissions([
            'dashboard.view',
            'inventory.view',
            'inventory.manage',
            'reports.view',
        ]);

        $analyst->syncPermissions([
            'dashboard.view',
            'reports.view',
            'reports.generate',
        ]);
    }
}
