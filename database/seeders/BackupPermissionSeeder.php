<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;


class BackupPermissionSeeder extends Seeder
{
    public function run()
    {

        $permissions = [
            'download-backup',
            'delete-backup',
            'create-backup',
        ];

        foreach ( $permissions as $permission ) {
            Permission::firstOrCreate([ 'name' => $permission ]);
        }

        $role = Role::firstOrCreate([ 'name' => 'backup' ]);
        $role->givePermissionTo($permissions);


        $user = User::where('email', 'admin@kiu.edu.pk')->first();

        if ( $user && !$user->hasRole('backup') ) {
            $user->assignRole('backup');
        }

    }
}
