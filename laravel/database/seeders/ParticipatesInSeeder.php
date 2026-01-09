<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Participates In Seeder
 *
 * Seeds team participation records linking users to teams.
 * Represents which users are members of which teams for races.
 *
 * Participations:
 * - Main teams with 1-2 participants each
 * - Test teams (991, 992) with USR_TEST in both for conflict testing
 */
class ParticipatesInSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates team participation records using direct DB insertion for timestamp management.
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
