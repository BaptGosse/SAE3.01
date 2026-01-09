<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Race Type Factory
 *
 * Generates fake data for RaceType model instances.
 * Race types classify races by distance/duration categories (Sprint, Short, Medium, Long, Discovery).
 *
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RaceType>
 */
class RaceTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * Generates a race type with auto-incrementing ID and randomized category label.
     * The static counter ensures unique race IDs within the same request/test.
     *
     * @return array<string, mixed> Array of race type attributes
     */
    public function definition(): array
    {
        // Static counter to ensure unique race IDs during test execution
        static $raceTypeId = 1;

        return [
            // Auto-incrementing race type identifier
            'race_id' => $raceTypeId++,
            // Random race category from predefined French labels (Sprint/Short/Medium/Long/Discovery)
            'race_label' => $this->faker->randomElement(['Sprint', 'Courte', 'Moyenne', 'Longue', 'Découverte']),
        ];
    }
}
