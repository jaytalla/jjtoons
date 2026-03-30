<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndUsersSeeder extends Seeder
{
    /**
     * Seed the application's roles and users.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view-dashboard',
            'view-users',
            'view-database',
            'view-settings',
            'view-profile',
            'view-profile-settings',
            'view-password-settings',
            'view-two-factor-settings',
            'view-appearance-settings',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $admin = Role::findOrCreate('admin', 'web');
        $employee = Role::findOrCreate('employee', 'web');

        $admin->syncPermissions($permissions);

        $employee->syncPermissions([
            'view-dashboard',
            'view-profile',
            'view-ar-report',
        ]);

        $jay = User::updateOrCreate(
            ['email' => 'jaytalla@dswd.gov.ph'],
            ['name' => 'Jay Talla', 'password' => 'qwe'],
        );
        $jay->syncRoles(['admin']);

        $admin = User::updateOrCreate(
            ['email' => 'admin@dswd.gov.ph'],
            ['name' => 'Admin User', 'password' => 'qwe'],
        );
        $admin->syncRoles(['admin']);

        $employee = User::updateOrCreate(
            ['email' => 'employee@dswd.gov.ph'],
            ['name' => 'Employee User', 'password' => 'qwe'],
        );
        $employee->syncRoles(['employee']);
    }
}
