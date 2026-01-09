<?php

namespace Database\Factories;

use App\Models\Race;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Team Factory
 *
 * Generates fake data for Team model instances.
 * Teams are groups of participants competing together in a race.
 * Tracks payment status, race results (time/points), and bib numbers.
 *
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Team>
 */
class TeamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * Creates a team with unique bib number and unpaid status.
     * Results (time/points) are null by default as they're set after race completion.
     *
     * @return array<string, mixed> Array of team attributes
     */
    public function definition(): array
    {
        // Static counter for unique team IDs within test execution
        static $teamId = 1;

        return [
            // Auto-incrementing team identifier
            'team_id' => $teamId++,
            // Race this team is registered for (automatically creates associated race)
            'race_id' => Race::factory(),
            // Team captain/creator user (automatically creates associated user)
            'user_id' => User::factory(),
            // Team name (2 random words combined)
            'team_name' => $this->faker->words(2, true),
            // Team logo/image (null by default)
            'team_image' => null,
            // Unique bib/dossard number for race identification (1-9999)
            'team_bib_number' => $this->faker->unique()->numberBetween(1, 9999),
            // Payment status (0.00 = not paid, represents amount paid in euros)
            'team_is_paid' => 0.00,
            // Total race completion time in seconds (null until race is completed)
            'team_total_time' => null,
            // Total points scored (null until race is scored)
            'team_total_point' => null,
        ];
    }
}
