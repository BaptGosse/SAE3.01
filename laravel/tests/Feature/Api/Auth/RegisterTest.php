<?php

namespace Tests\Feature\Api\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles for tests
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RoleSeeder']);
    }

    /**
     * Test successful user registration via API.
     */
    public function test_user_can_register_successfully(): void
    {
        $userData = [
            'firstname' => 'Jean',
            'lastname' => 'Dupont',
            'email' => 'jean.dupont@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'birth_date' => '1990-01-15',
            'address' => '123 Rue de la Paix',
            'city' => 'Paris',
            'postal_code' => '75001',
            'country' => 'France',
            'phone' => '06 12 34 56 78',
        ];

        $response = $this->postJson('/api/v1/register', $userData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'user' => [
                    'user_id',
                    'user_firstname',
                    'user_name',
                    'user_email',
                    'user_birth_date',
                    'user_phone',
                    'user_address',
                    'user_city',
                    'user_postal_code',
                    'user_country',
                ],
            ])
            ->assertJson([
                'message' => 'User registered successfully',
                'user' => [
                    'user_firstname' => 'Jean',
                    'user_name' => 'DUPONT',
                    'user_email' => 'jean.dupont@example.com',
                ],
            ]);

        $this->assertDatabaseHas('vik_user', [
            'user_email' => 'jean.dupont@example.com',
            'user_firstname' => 'Jean',
            'user_name' => 'DUPONT',
        ]);
    }

    /**
     * Test user registration with licensed member.
     */
    public function test_user_can_register_as_licensed_member(): void
    {
        // Create a club for testing
        $club = \App\Models\Club::factory()->create();

        $userData = [
            'firstname' => 'Marie',
            'lastname' => 'Martin',
            'email' => 'marie.martin@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'birth_date' => '1992-03-20',
            'address' => '456 Avenue des Champs',
            'city' => 'Lyon',
            'postal_code' => '69001',
            'country' => 'France',
            'is_licensed' => true,
            'license_number' => 'LIC123456',
            'club_id' => $club->club_id,
        ];

        $response = $this->postJson('/api/v1/register', $userData);

        $response->assertStatus(201);

        $this->assertDatabaseHas('vik_user', [
            'user_email' => 'marie.martin@example.com',
        ]);

        $user = User::query()->where('user_email', 'marie.martin@example.com')->first();

        $this->assertDatabaseHas('vik_member', [
            'user_id' => $user->user_id,
            'club_id' => $club->club_id,
            'memb_license_number' => 'LIC123456',
        ]);
    }

    /**
     * Test registration fails with invalid email.
     */
    public function test_registration_fails_with_invalid_email(): void
    {
        $userData = [
            'firstname' => 'Jean',
            'lastname' => 'Dupont',
            'email' => 'invalid-email',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'birth_date' => '1990-01-15',
            'address' => '123 Rue de la Paix',
            'city' => 'Paris',
            'postal_code' => '75001',
        ];

        $response = $this->postJson('/api/v1/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /**
     * Test registration fails with duplicate email.
     */
    public function test_registration_fails_with_duplicate_email(): void
    {
        User::factory()->create([
            'user_email' => 'existing@example.com',
        ]);

        $userData = [
            'firstname' => 'Jean',
            'lastname' => 'Dupont',
            'email' => 'existing@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'birth_date' => '1990-01-15',
            'address' => '123 Rue de la Paix',
            'city' => 'Paris',
            'postal_code' => '75001',
        ];

        $response = $this->postJson('/api/v1/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /**
     * Test registration fails with weak password.
     */
    public function test_registration_fails_with_weak_password(): void
    {
        $userData = [
            'firstname' => 'Jean',
            'lastname' => 'Dupont',
            'email' => 'jean.dupont@example.com',
            'password' => 'weak',
            'password_confirmation' => 'weak',
            'birth_date' => '1990-01-15',
            'address' => '123 Rue de la Paix',
            'city' => 'Paris',
            'postal_code' => '75001',
        ];

        $response = $this->postJson('/api/v1/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    /**
     * Test registration fails with missing required fields.
     */
    public function test_registration_fails_with_missing_fields(): void
    {
        $userData = [
            'email' => 'jean.dupont@example.com',
        ];

        $response = $this->postJson('/api/v1/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'firstname',
                'lastname',
                'password',
                'birth_date',
                'address',
                'city',
                'postal_code',
            ]);
    }
}
