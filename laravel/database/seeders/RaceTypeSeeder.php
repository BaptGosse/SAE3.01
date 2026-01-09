<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Race Type Seeder
 *
 * Seeds the predefined race type classifications used throughout the application.
 * These types categorize races as either competitive or leisure/recreational.
 *
 * Race Types:
 * - Compétition (ID: 1) - Competitive races with timing and rankings
 * - Rando/Loisirs (ID: 2) - Leisure/recreational races without competitive pressure
 */
class RaceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates the two standard race type classifications.
     */
    public function run(): void
    {
        $raceTypes = [
            // Competitive race type for timed competitions with rankings
            ['race_id' => 1, 'race_label' => 'Compétition'],
            // Leisure/recreational race type for non-competitive participation
            ['race_id' => 2, 'race_label' => 'Rando/Loisirs'],
        ];

        foreach ($raceTypes as $raceType) {
            \App\Models\RaceType::create($raceType);
        }
    }
}
