<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Club>
 */
class ClubFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'club_id' => $this->faker->unique()->randomNumber(8, true), // Use unique random number
            'user_id' => User::factory(),
            'club_name' => $this->faker->company,
            'club_address' => $this->faker->streetAddress,
            'club_postal_code' => $this->faker->postcode,
        ];
    }
}
