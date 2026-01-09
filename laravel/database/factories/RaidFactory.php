<?php

namespace Database\Factories;

use App\Models\Club;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Raid>
 */
class RaidFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $raidId = 1;

        return [
            'raid_id' => $raidId++,
            'user_id' => User::factory(),
            'club_id' => Club::factory(),
            'raid_name' => $this->faker->words(3, true),
            'raid_start_insc' => now(),
            'raid_end_insc' => now()->addDays(60),
            'raid_start' => now()->addDays(30),
            'raid_end' => now()->addDays(32),
            'raid_contact_info' => $this->faker->email,
            'raid_website' => $this->faker->url,
            'raid_address' => $this->faker->address,
            'raid_image' => null,
        ];
    }
}
