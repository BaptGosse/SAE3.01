<?php

namespace Database\Factories;

use App\Models\Club;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Member>
 */
class MemberFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Member::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(), // Automatically creates a user if not provided
            'club_id' => Club::factory(), // Automatically creates a club if not provided
            'memb_license_number' => $this->faker->unique()->randomNumber(8),
            'validated_status' => 0,
        ];
    }

    /**
     * Indicate that the member is validated.
     */
    public function validated(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'validated_status' => 1,
            ];
        });
    }
}