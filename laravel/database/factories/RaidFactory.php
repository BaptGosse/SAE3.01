<?php

namespace Database\Factories;

use App\Models\Club;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Raid Factory
 *
 * Generates fake data for Raid (event) model instances.
 * A raid represents a multi-race sporting event organized by a club/user.
 * Includes registration periods, event dates, contact information, and venue details.
 *
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Raid>
 */
class RaidFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * Creates a raid event with realistic timeline:
     * - Registration opens immediately
     * - Registration closes in 60 days
     * - Event starts in 30 days
     * - Event ends in 32 days (2-day event)
     *
     * @return array<string, mixed> Array of raid attributes
     */
    public function definition(): array
    {
        // Static counter for unique raid IDs within test execution
        static $raidId = 1;

        return [
            // Auto-incrementing raid identifier
            'raid_id' => $raidId++,
            // Organizer user (automatically creates associated user)
            'user_id' => User::factory(),
            // Organizing club (automatically creates associated club)
            'club_id' => Club::factory(),
            // Raid name (3 random words combined into a single string)
            'raid_name' => $this->faker->words(3, true),
            // Registration period start date (opens immediately)
            'raid_start_insc' => now(),
            // Registration period end date (closes 60 days from now)
            'raid_end_insc' => now()->addDays(60),
            // Event start date (30 days from now)
            'raid_start' => now()->addDays(30),
            // Event end date (32 days from now, making it a 2-day event)
            'raid_end' => now()->addDays(32),
            // Contact email for raid inquiries
            'raid_contact_info' => $this->faker->email,
            // Official raid website URL
            'raid_website' => $this->faker->url,
            // Physical address of raid venue
            'raid_address' => $this->faker->address,
            // Raid promotional image (null by default)
            'raid_image' => null,
        ];
    }
}
