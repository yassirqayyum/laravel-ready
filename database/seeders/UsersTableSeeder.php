<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class UsersTableSeeder extends Seeder
{
    public function run()
    {
        $user = User::updateOrCreate(
            [ 'email' => 'admin@kiu.edu.pk' ],
            [
                'name'     => 'SAJID ALI',
                'password' => Hash::make('12345678'),
            ]
        );

        $user->assignRole('backend');
    }
}
