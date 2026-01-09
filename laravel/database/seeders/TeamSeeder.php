<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

/**
 * Team Seeder
 *
 * Seeds race teams registered for various races.
 * Teams represent groups of participants competing together.
 *
 * Teams:
 * - 5 main teams across different races with varied payment/completion status
 * - 2 test teams (991, 992) for conflict scenario testing (same user in overlapping races)
 */
class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates 7 teams total: 5 main teams and 2 test scenario teams.
     */
    public function run(): void
    {
        $teams = [
            ['team_id' => 501, 'race_id' => 101, 'user_id' => 'USR003', 'team_name' => 'Team Vikings', 'team_image' => null, 'team_bib_number' => 101, 'team_is_paid' => 0.00, 'team_total_time' => null, 'team_total_point' => null],
            ['team_id' => 502, 'race_id' => 101, 'user_id' => 'USR006', 'team_name' => 'Gazelles de Caen', 'team_image' => null, 'team_bib_number' => 102, 'team_is_paid' => 30.00, 'team_total_time' => null, 'team_total_point' => null],
            ['team_id' => 503, 'race_id' => 102, 'user_id' => 'USR010', 'team_name' => 'Famille Richard', 'team_image' => null, 'team_bib_number' => 201, 'team_is_paid' => 20.00, 'team_total_time' => 120, 'team_total_point' => 45],
            ['team_id' => 504, 'race_id' => 201, 'user_id' => 'USR014', 'team_name' => 'Raid Masters', 'team_image' => null, 'team_bib_number' => 301, 'team_is_paid' => 0.00, 'team_total_time' => null, 'team_total_point' => null],
            ['team_id' => 505, 'race_id' => 301, 'user_id' => 'USR025', 'team_name' => 'Bayeux Runners', 'team_image' => null, 'team_bib_number' => 401, 'team_is_paid' => 40.00, 'team_total_time' => 85, 'team_total_point' => 12],
            // Test scenario teams
            ['team_id' => 991, 'race_id' => 901, 'user_id' => 'USR_TEST', 'team_name' => 'Équipe Matin', 'team_image' => null, 'team_bib_number' => 901, 'team_is_paid' => 0.00, 'team_total_time' => null, 'team_total_point' => null],
            ['team_id' => 992, 'race_id' => 902, 'user_id' => 'USR_TEST', 'team_name' => 'Équipe Midi', 'team_image' => null, 'team_bib_number' => 902, 'team_is_paid' => 0.00, 'team_total_time' => null, 'team_total_point' => null],
        ];

        foreach ($teams as $team) {
            Team::create($team);
        }
    }
}
