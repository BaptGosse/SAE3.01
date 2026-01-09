<?php

namespace Database\Factories;

use App\Models\RaceType;
use App\Models\Raid;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Race Factory
 *
 * Generates fake data for Race model instances.
 * Races are individual competitions within a raid event (e.g., Sprint, Marathon, Trail).
 * Includes difficulty levels, participant limits, age restrictions, pricing, and timing chip usage.
 *
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Race>
 */
class RaceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * Creates a 4-hour race starting 30 days from now with:
     * - Adult participants (18+)
     * - 1-100 participant capacity
     * - Random difficulty level (Easy/Medium/Hard)
     * - Optional timing chip usage
     *
     * @return array<string, mixed> Array of race attributes
     */
    public function definition(): array
    {
        // Static counter for unique race IDs within test execution
        static $raceId = 1;

        return [
            // Auto-incrementing race identifier
            'race_id' => $raceId++,
            // Parent raid event this race belongs to (automatically creates associated raid)
            'raid_id' => Raid::factory(),
            // Race type/category allocation (Sprint, Short, Medium, Long, Discovery)
            'race_id_vik_allocate' => RaceType::factory(),
            // Race organizer/creator user (automatically creates associated user)
            'user_id' => User::factory(),
            // Race name (3 random words combined)
            'race_name' => $this->faker->words(3, true),
            // Race start date/time (30 days from now)
            'race_start' => now()->addDays(30),
            // Race end date/time (4 hours after start)
            'race_end' => now()->addDays(30)->addHours(4),
            // Minimum participants required for race to proceed
            'race_min_participant' => 1,
            // Maximum participants allowed (capacity limit)
            'race_max_participant' => 100,
            // Difficulty level in French (Easy/Medium/Hard)
            'race_difficulty' => $this->faker->randomElement(['Facile', 'Moyen', 'Difficile']),
            // License/registration price in euros (10-50 EUR range)
            'race_licprice' => $this->faker->randomFloat(2, 10, 50),
            // Race start/finish location address
            'race_address' => $this->faker->address,
            // Whether race uses electronic timing chips (true/false)
            'race_puce' => $this->faker->boolean,
            // Minimum age to participate (18 years)
            'race_min_age' => 18,
            // Maximum age limit (99 years, effectively no upper limit)
            'race_limit_age' => 99,
            // Age of majority threshold for legal requirements (18 years)
            'race_major_age' => 18,
            // Minimum number of teams required for race
            'race_min_team' => 1,
            // Maximum number of teams allowed (null = unlimited)
            'race_max_team' => null,
            // Maximum participants per team (null = no limit)
            'race_max_participant_team' => null,
            // Optional meal price in euros (5-20 EUR range)
            'race_meal_price' => $this->faker->randomFloat(2, 5, 20),
        ];
    }
}
