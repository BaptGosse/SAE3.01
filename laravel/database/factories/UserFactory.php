<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * User Factory
 *
 * Generates fake data for User model instances.
 * Users are the core entity representing participants, organizers, and administrators.
 * Includes personal information, authentication details, and medical documentation tracking.
 *
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     *
     * Cached to avoid rehashing the same password multiple times during test execution.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * Creates a user with realistic French phone number format (6XX XXX XXX or 7XX XXX XXX),
     * adult age (18+), and default password 'password' for all test users.
     *
     * @return array<string, mixed> Array of user attributes
     */
    public function definition(): array
    {
        return [
            // Unique user ID with 'USR_' prefix followed by timestamp-based unique ID
            'user_id' => 'USR_'.uniqid(),
            // User's first name (generated using locale-appropriate names)
            'user_firstname' => fake()->firstName(),
            // User's last name/family name
            'user_name' => fake()->lastName(),
            // Unique email address (safe for testing, won't send actual emails)
            'user_email' => fake()->unique()->safeEmail(),
            // Hashed password (default: 'password', cached to improve performance)
            'user_password' => static::$password ??= Hash::make('password'),
            // Birth date ensuring user is at least 18 years old (adult requirement)
            'user_birth_date' => fake()->date('Y-m-d', '-18 years'),
            // French mobile phone number format (6XX or 7XX million range)
            'user_phone' => fake()->numberBetween(600000000, 799999999),
            // Path to uploaded medical certificate (null until user uploads document)
            'user_medical_doc_path' => null,
            // Laravel's remember me token for persistent login sessions
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Create an unverified user state.
     *
     * Use this state for testing email verification flows.
     * Example: User::factory()->unverified()->create()
     *
     * @return static Factory instance with unverified state
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            // Remove email verification timestamp to mark as unverified
            'email_verified_at' => null,
        ]);
    }
}
