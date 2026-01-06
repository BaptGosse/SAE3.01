<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $counter = 1;

        return [
            'user_id' => 'USR'.str_pad((string) $counter++, 3, '0', STR_PAD_LEFT),
            'user_firstname' => fake()->firstName(),
            'user_lastname' => fake()->lastName(),
            'user_email' => fake()->unique()->safeEmail(),
            'user_pwd' => static::$password ??= Hash::make('password'),
            'user_birthdate' => fake()->date('Y-m-d', '-18 years'),
            'user_phone' => fake()->numerify('06########'),
            'user_medical_certificate' => null,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
