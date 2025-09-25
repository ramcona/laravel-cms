<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()['cache']->forget('spatie.permission.cache');

        // Create Permissions
        $permissions = [
            // Dashboard
            'view-dashboard',

            // Users
            'view-users', 'create-users', 'edit-users', 'delete-users', 'assign-roles', 'bulk-users', 'export-users', 'import-users',

            // Roles
            'view-roles', 'create-roles', 'edit-roles', 'delete-roles', 'assign-permissions',

            // Permissions
            'view-permissions', 'create-permissions', 'edit-permissions', 'delete-permissions',

            // Routes
            'view-routes', 'edit-routes', 'sync-routes', 'assign-route-permissions',

            // UPT
            'view-upt', 'create-upt', 'edit-upt', 'delete-upt', 'export-upt', 'import-upt',

            // ULTG
            'view-ultg', 'create-ultg', 'edit-ultg', 'delete-ultg', 'export-ultg', 'import-ultg',

            // Settings
            'view-settings', 'edit-settings', 'backup-system', 'restore-system',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles and assign permissions
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdminRole->givePermissionTo(Permission::all());

        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $adminRole->givePermissionTo([
            'view-dashboard',
            'view-users', 'create-users', 'edit-users', 'delete-users', 'assign-roles', 'bulk-users', 'export-users', 'import-users',
            'view-roles', 'create-roles', 'edit-roles', 'delete-roles', 'assign-permissions',
            'view-permissions', 'create-permissions', 'edit-permissions', 'delete-permissions',
            'view-routes', 'edit-routes', 'sync-routes', 'assign-route-permissions',
            'view-upt', 'create-upt', 'edit-upt', 'delete-upt', 'export-upt', 'import-upt',
            'view-ultg', 'create-ultg', 'edit-ultg', 'delete-ultg', 'export-ultg', 'import-ultg',
            'view-settings', 'edit-settings',
        ]);

        $editorRole = Role::firstOrCreate(['name' => 'Editor']);
        $editorRole->givePermissionTo([
            'view-dashboard',
            'view-upt', 'create-upt', 'edit-upt', 'export-upt', 'import-upt',
            'view-ultg', 'create-ultg', 'edit-ultg', 'export-ultg', 'import-ultg',
        ]);

        $viewerRole = Role::firstOrCreate(['name' => 'Viewer']);
        $viewerRole->givePermissionTo([
            'view-dashboard',
            'view-users',
            'view-roles',
            'view-permissions',
            'view-routes',
            'view-upt',
            'view-ultg',
            'view-settings',
        ]);

        // Create default users
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
            ]
        );
        $superAdmin->assignRole('Super Admin');

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole('Admin');

        $editor = User::firstOrCreate(
            ['email' => 'editor@example.com'],
            [
                'name' => 'Editor',
                'password' => Hash::make('password'),
            ]
        );
        $editor->assignRole('Editor');
    }
}
