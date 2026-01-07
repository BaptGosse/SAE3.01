<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RaceType>
 */
class RaceTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $raceTypeId = 1;

        return [
            'race_id' => $raceTypeId++,
            'race_label' => $this->faker->randomElement(['Sprint', 'Courte', 'Moyenne', 'Longue', 'Découverte']),
        ];
    }
}
