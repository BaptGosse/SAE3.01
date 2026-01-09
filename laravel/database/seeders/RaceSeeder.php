<?php

namespace Database\Seeders;

use App\Models\Race;
use Illuminate\Database\Seeder;

/**
 * Race Seeder
 *
 * Seeds individual race competitions within raid events.
 * Includes main races for testing normal operations and test races for conflict scenarios.
 *
 * Races:
 * - 4 main races across 3 raids with varied difficulty, age restrictions, and pricing
 * - 2 test races (901, 902) for testing time conflict scenarios with overlapping schedules
 */
class RaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates 6 races total: 4 main races and 2 test scenario races.
     */
    public function run(): void
    {
        $races = [
            // Main races for normal testing
            [
                'race_id' => 101,
                'raid_id' => 10,
                'race_id_vik_allocate' => 1,
                'user_id' => 'USR001',
                'race_name' => 'Expert Orientation',
                'race_start' => '2026-03-20 09:00',
                'race_end' => '2026-03-20 15:00',
                'race_min_participant' => 10,
                'race_max_participant' => 50,
                'race_difficulty' => 'Expert',
                'race_licprice' => 5.00,
                'race_address' => 'Grimbosq Sud',
                'race_puce' => 1,
                'race_min_age' => 12,
                'race_limit_age' => 16,
                'race_major_age' => 18,
                'race_min_team' => 5,
                'race_max_team' => 25,
                'race_max_participant_team' => 3,
                'race_meal_price' => 12.00,
            ],
            [
                'race_id' => 102,
                'raid_id' => 10,
                'race_id_vik_allocate' => 2,
                'user_id' => 'USR001',
                'race_name' => 'Découverte Famille',
                'race_start' => '2026-03-21 10:00',
                'race_end' => '2026-03-21 13:00',
                'race_min_participant' => 5,
                'race_max_participant' => 100,
                'race_difficulty' => 'Facile',
                'race_licprice' => 2.00,
                'race_address' => 'Grimbosq Nord',
                'race_puce' => 0,
                'race_min_age' => 8,
                'race_limit_age' => 12,
                'race_major_age' => 18,
                'race_min_team' => 2,
                'race_max_team' => 50,
                'race_max_participant_team' => 4,
                'race_meal_price' => 10.00,
            ],
            [
                'race_id' => 201,
                'raid_id' => 20,
                'race_id_vik_allocate' => 1,
                'user_id' => 'USR007',
                'race_name' => 'Clécy Vertical',
                'race_start' => '2026-05-16 08:00',
                'race_end' => '2026-05-16 18:00',
                'race_min_participant' => 15,
                'race_max_participant' => 60,
                'race_difficulty' => 'Difficile',
                'race_licprice' => 10.00,
                'race_address' => 'Viaduc',
                'race_puce' => 1,
                'race_min_age' => 16,
                'race_limit_age' => 18,
                'race_major_age' => 21,
                'race_min_team' => 2,
                'race_max_team' => 30,
                'race_max_participant_team' => 2,
                'race_meal_price' => 15.00,
            ],
            [
                'race_id' => 301,
                'raid_id' => 30,
                'race_id_vik_allocate' => 1,
                'user_id' => 'USR017',
                'race_name' => 'Bayeux Night Run',
                'race_start' => '2026-09-10 21:00',
                'race_end' => '2026-09-10 23:30',
                'race_min_participant' => 20,
                'race_max_participant' => 150,
                'race_difficulty' => 'Moyen',
                'race_licprice' => 5.00,
                'race_address' => 'Cathédrale',
                'race_puce' => 1,
                'race_min_age' => 15,
                'race_limit_age' => 18,
                'race_major_age' => 18,
                'race_min_team' => 1,
                'race_max_team' => 75,
                'race_max_participant_team' => 2,
                'race_meal_price' => null,
            ],
            // Test scenarios for race time conflicts
            [
                'race_id' => 901,
                'raid_id' => 10,
                'race_id_vik_allocate' => 1,
                'user_id' => 'USR001',
                'race_name' => 'Course Matin',
                'race_start' => '2026-03-20 08:00:00',
                'race_end' => '2026-03-20 11:00:00',
                'race_min_participant' => 5,
                'race_max_participant' => 50,
                'race_difficulty' => 'Moyen',
                'race_licprice' => 5.00,
                'race_address' => 'Zone A',
                'race_puce' => 1,
                'race_min_age' => 18,
                'race_limit_age' => 18,
                'race_major_age' => 18,
                'race_min_team' => null,
                'race_max_team' => null,
                'race_max_participant_team' => null,
                'race_meal_price' => null,
            ],
            [
                'race_id' => 902,
                'raid_id' => 10,
                'race_id_vik_allocate' => 1,
                'user_id' => 'USR001',
                'race_name' => 'Course Midi',
                'race_start' => '2026-03-20 10:00:00',
                'race_end' => '2026-03-20 13:00:00',
                'race_min_participant' => 5,
                'race_max_participant' => 50,
                'race_difficulty' => 'Moyen',
                'race_licprice' => 5.00,
                'race_address' => 'Zone B',
                'race_puce' => 1,
                'race_min_age' => 18,
                'race_limit_age' => 18,
                'race_major_age' => 18,
                'race_min_team' => null,
                'race_max_team' => null,
                'race_max_participant_team' => null,
                'race_meal_price' => null,
            ],
        ];

        foreach ($races as $race) {
            Race::create($race);
        }
    }
}
