<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AuditFakeSeeder extends Seeder
{
    public function run(): void
    {

        $users = DB::connection('hrm')
                   ->table('users')
                   ->pluck('id')
                   ->toArray();

        $models = [
            'App\\Models\\Employee',
            'App\\Models\\Leave',
            'App\\Models\\Department',
        ];

        $events = [ 'created', 'updated', 'deleted' ];

        for ( $i = 1; $i <= 50; $i++ ) {

            DB::connection('audits')
              ->table('audits')
              ->insert([
                  'user_id'   => $users[array_rand($users)] ?? NULL,
                  'user_type' => 'App\\Models\\User',

                  'event'          => $events[array_rand($events)],
                  'auditable_id'   => rand(1, 20),
                  'auditable_type' => $models[array_rand($models)],

                  'old_values' => json_encode([
                      'name'   => 'Old Name ' . $i,
                      'status' => 'inactive',
                  ]),

                  'new_values' => json_encode([
                      'name'   => 'New Name ' . $i,
                      'status' => 'active',
                  ]),

                  'url'        => url('/admin'),
                  'ip_address' => '127.0.0.1',
                  'user_agent' => 'Fake Seeder',

                  'created_at' => Carbon::now()->subDays(rand(0, 30)),
                  'updated_at' => Carbon::now()->subDays(rand(0, 30)),
              ]);
        }
    }
}
