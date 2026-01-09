<?php

namespace Database\Factories;

use App\Models\Club;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Member Factory
 *
 * Generates fake data for Member model instances.
 * Members represent the relationship between users and clubs.
 * Tracks club membership validation status and license numbers.
 *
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
     * Creates an unvalidated club membership with unique license number.
     * By default, memberships require admin validation before becoming active.
     *
     * @return array<string, mixed> Array of member attributes
     */
    public function definition(): array
    {
        return [
            // User requesting club membership (automatically creates associated user)
            'user_id' => User::factory(),
            // Club being joined (automatically creates associated club)
            'club_id' => Club::factory(),
            // Unique 8-digit sports license/membership number
            'memb_license_number' => $this->faker->unique()->randomNumber(8),
            // Validation status (0 = pending validation, 1 = validated by club admin)
            'validated_status' => 0,
        ];
    }

    /**
     * Create a validated member state.
     *
     * Use this state when you need a member that has been approved by club administrators.
     * Example: Member::factory()->validated()->create()
     *
     * @return Factory Factory instance with validated state
     */
    public function validated(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                // Set membership as validated/approved
                'validated_status' => 1,
            ];
        });
    }
}
