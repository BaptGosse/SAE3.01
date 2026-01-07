<?php

namespace Database\Factories;

use App\Models\RaceType;
use App\Models\Raid;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Race>
 */
class RaceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $raceId = 1;

        return [
            'race_id' => $raceId++,
            'raid_id' => Raid::factory(),
            'race_id_vik_allocate' => RaceType::factory(),
            'user_id' => User::factory(),
            'race_name' => $this->faker->words(3, true),
            'race_start' => now()->addDays(30),
            'race_end' => now()->addDays(30)->addHours(4),
            'race_min_participant' => 1,
            'race_max_participant' => 100,
            'race_difficulty' => $this->faker->randomElement(['Facile', 'Moyen', 'Difficile']),
            'race_licprice' => $this->faker->randomFloat(2, 10, 50),
            'race_address' => $this->faker->address,
            'race_puce' => $this->faker->boolean,
            'race_min_age' => 18,
            'race_limit_age' => 99,
            'race_major_age' => 18,
            'race_min_team' => 1,
            'race_max_team' => null,
            'race_max_participant_team' => null,
            'race_meal_price' => $this->faker->randomFloat(2, 5, 20),
        ];
    }
}
