<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class UserPermissionsTableSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'manage backend dashboard',
            'manage applicant dashboard',
            'manage-settings',
            'manage-primary-settings',
            'manage users',
        ];

        foreach ( $permissions as $name ) {

            Permission::updateOrCreate([
                'name'       => $name,
                'guard_name' => 'web',
            ]);
        }
    }
}
