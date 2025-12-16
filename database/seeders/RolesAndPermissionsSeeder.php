<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // permissions
        $permissions = [
            'locations.view',
            'locations.create',
            'locations.edit',
            'locations.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // roles
        $viewer = Role::firstOrCreate(['name' => 'viewer']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);

        // assign permissions
        $viewer->givePermissionTo(['locations.view']);

        $admin->givePermissionTo([
            'locations.view',
            'locations.create',
            'locations.edit',
        ]);

        $superAdmin->givePermissionTo(Permission::all());
    }
}
