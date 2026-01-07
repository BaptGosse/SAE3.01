<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RaceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $raceTypes = [
            ['race_id' => 1, 'race_label' => 'Compétition'],
            ['race_id' => 2, 'race_label' => 'Rando/Loisirs'],
        ];

        foreach ($raceTypes as $raceType) {
            \App\Models\RaceType::create($raceType);
        }
    }
}
