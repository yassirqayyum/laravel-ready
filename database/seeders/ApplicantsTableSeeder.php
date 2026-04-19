<?php

namespace Database\Seeders;


use App\Models\Applicant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ApplicantsTableSeeder extends Seeder
{
    public function run()
    {
        $applicants = [
            [
                'name'     => 'Test Applicant',
                'email'    => 'applicant@kiu.edu.pk',
                'password' => '12345678',
            ],
        ];

        foreach ( $applicants as $data ) {

            Applicant::updateOrCreate(
                [ 'email' => $data['email'] ],
                [
                    'name'     => $data['name'],
                    'password' => Hash::make($data['password']),
                ]
            );
        }
    }
}
