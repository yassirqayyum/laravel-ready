<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserRolesTableSeeder extends Seeder
{
    public function run()
    {
        $roles = [ 'backend' ];

        foreach ( $roles as $roleName ) {

            $role = Role::updateOrCreate([
                'name'       => $roleName,
                'guard_name' => 'web'
            ]);

            $permissions = Permission::where('guard_name', 'web')->get();

            $role->syncPermissions($permissions);
        }
    }
}
