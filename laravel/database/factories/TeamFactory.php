<?php

namespace Database\Factories;

use App\Models\Race;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Team>
 */
class TeamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $teamId = 1;

        return [
            'team_id' => $teamId++,
            'race_id' => Race::factory(),
            'user_id' => User::factory(),
            'team_name' => $this->faker->words(2, true),
            'team_image' => null,
            'team_bib_number' => $this->faker->unique()->numberBetween(1, 9999),
            'team_is_paid' => 0.00,
            'team_total_time' => null,
            'team_total_point' => null,
        ];
    }
}
