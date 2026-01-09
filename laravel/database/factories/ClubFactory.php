<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Club Factory
 *
 * Generates fake data for Club model instances.
 * Clubs are sporting organizations that can organize raids and have members.
 * Each club has an owner/manager user and physical location details.
 *
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Club>
 */
class ClubFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * Creates a club with unique 8-digit ID, realistic company name as club name,
     * and complete address information.
     *
     * @return array<string, mixed> Array of club attributes
     */
    public function definition(): array
    {
        return [
            // Unique 8-digit club identifier (ensuring it's strictly positive)
            'club_id' => $this->faker->unique()->randomNumber(8, true),
            // Club owner/manager user (automatically creates associated user)
            'user_id' => User::factory(),
            // Club name (using company names for realistic sporting club names)
            'club_name' => $this->faker->company,
            // Street address of club headquarters
            'club_address' => $this->faker->streetAddress,
            // Postal/zip code for club location
            'club_postal_code' => $this->faker->postcode,
        ];
    }
}
