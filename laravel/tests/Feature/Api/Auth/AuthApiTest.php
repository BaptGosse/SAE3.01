<?php

namespace Tests\Feature\Api\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_can_register_new_user(): void
    {
        $userData = [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john.doe@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'birth_date' => '1990-01-15',
            'phone' => '06 12 34 56 78',
            'address' => '123 Test Street',
            'city' => 'Paris',
            'postal_code' => '75001',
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
                ],
            ]);

        $this->assertDatabaseHas('vik_user', [
            'user_email' => 'john.doe@example.com',
            'user_firstname' => 'John',
            'user_name' => 'DOE',
        ]);
    }

    public function test_register_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/register', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'firstname',
                'lastname',
                'email',
                'password',
            ]);
    }

    public function test_register_validates_email_format(): void
    {
        $userData = [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'invalid-email',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'birth_date' => '1990-01-15',
            'phone' => '06 12 34 56 78',
            'address' => '123 Test Street',
            'city' => 'Paris',
            'postal_code' => '75001',
        ];

        $response = $this->postJson('/api/v1/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_register_validates_unique_email(): void
    {
        $existingUser = User::factory()->create([
            'user_email' => 'existing@example.com',
        ]);

        $userData = [
            'firstname' => 'Jane',
            'lastname' => 'Smith',
            'email' => 'existing@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'birth_date' => '1992-05-20',
            'phone' => '06 12 34 56 78',
            'address' => '456 Test Avenue',
            'city' => 'Lyon',
            'postal_code' => '69001',
        ];

        $response = $this->postJson('/api/v1/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_register_validates_password_confirmation(): void
    {
        $userData = [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'DifferentPass123!',
            'birth_date' => '1990-01-15',
            'phone' => '06 12 34 56 78',
            'address' => '123 Test Street',
            'city' => 'Paris',
            'postal_code' => '75001',
        ];

        $response = $this->postJson('/api/v1/register', $userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'user_email' => 'test@example.com',
            'user_password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'user' => [
                    'user_id',
                    'user_email',
                    'user_firstname',
                    'user_name',
                ],
            ]);
    }

    public function test_cannot_login_with_invalid_email(): void
    {
        $user = User::factory()->create([
            'user_email' => 'test@example.com',
            'user_password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'wrong@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(422);
    }

    public function test_cannot_login_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'user_email' => 'test@example.com',
            'user_password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'test@example.com',
            'password' => 'wrong_password',
        ]);

        $response->assertStatus(422);
    }

    public function test_login_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/login', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_can_logout_when_authenticated(): void
    {
        $user = User::factory()->create([
            'user_email' => 'test@example.com',
            'user_password' => Hash::make('password123'),
        ]);

        $this->postJson('/api/v1/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response = $this->actingAs($user, 'web')
            ->postJson('/api/v1/logout');

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Logout successful',
            ]);
    }

    public function test_cannot_logout_when_unauthenticated(): void
    {
        $response = $this->postJson('/api/v1/logout');

        $response->assertStatus(401);
    }

    public function test_login_authenticates_user(): void
    {
        $user = User::factory()->create([
            'user_email' => 'test@example.com',
            'user_password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Login successful',
            ]);

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_register_hashes_password(): void
    {
        $userData = [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'birth_date' => '1990-01-15',
            'phone' => '06 12 34 56 78',
            'address' => '123 Test Street',
            'city' => 'Paris',
            'postal_code' => '75001',
        ];

        $this->postJson('/api/v1/register', $userData);

        $user = User::where('user_email', 'john@example.com')->first();

        $this->assertNotEquals('Password123!', $user->user_password);
        $this->assertTrue(Hash::check('Password123!', $user->user_password));
    }
}
