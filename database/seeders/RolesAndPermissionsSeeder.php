<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ očisti cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 2️⃣ PERMISIJE (minimalni set)
        $permissions = [
            'access admin',
            'approve users',
            'reject users',
            'view users',
            'edit users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // 3️⃣ ROLE
        $roles = [
            'super-admin',
            'admin',
            'editor',
            'user',
            'subscriber',
            'forwarder',
            'airline',
        ];

        foreach ($roles as $roleName) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            // 4️⃣ dodela permisija po roli
            match ($roleName) {
                'admin' => $role->syncPermissions([
                    'access admin',
                    'view users',
                ]),

                'editor' => $role->syncPermissions([
                    'access admin',
                ]),

                default => null,
            };
        }

        // ❗ super-admin NE MORA da ima permissions
        // Gate::before mu daje sve
    }
}
