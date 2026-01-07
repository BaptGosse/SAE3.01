<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParticipatesInSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $participations = [
            ['team_id' => 501, 'user_id' => 'USR003'],
            ['team_id' => 501, 'user_id' => 'USR004'],
            ['team_id' => 501, 'user_id' => 'USR005'],
            ['team_id' => 502, 'user_id' => 'USR006'],
            ['team_id' => 502, 'user_id' => 'USR008'],
            ['team_id' => 503, 'user_id' => 'USR010'],
            ['team_id' => 503, 'user_id' => 'USR013'],
            ['team_id' => 504, 'user_id' => 'USR014'],
            ['team_id' => 504, 'user_id' => 'USR015'],
            ['team_id' => 505, 'user_id' => 'USR025'],
            ['team_id' => 505, 'user_id' => 'USR022'],
            // Test scenario participations
            ['team_id' => 991, 'user_id' => 'USR_TEST'],
            ['team_id' => 992, 'user_id' => 'USR_TEST'],
        ];

        foreach ($participations as $participation) {
            DB::table('vik_participates_in')->insert(array_merge($participation, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
