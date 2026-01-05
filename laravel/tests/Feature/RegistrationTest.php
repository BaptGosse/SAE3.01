<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/auth/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/auth/register', [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'birth_date' => '1990-01-15',
            'phone' => '0612345678',
            'address' => '6 rue Anton Tchekhov, 75018 Paris',
            'is_licensed' => '0',
        ]);

        // Vérifier que l'utilisateur a été créé avec les bonnes données
        $this->assertDatabaseHas('users', [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'test@example.com',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/');
    }

    public function test_registration_requires_firstname(): void
    {
        $response = $this->post('/auth/register', [
            'firstname' => '',
            'lastname' => 'Doe',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'birth_date' => '1990-01-01',
            'phone' => '0612345678',
            'address' => '6 rue Test',
        ]);

        $response->assertSessionHasErrors('firstname');
        $this->assertGuest();
    }

    public function test_registration_requires_email(): void
    {
        $response = $this->post('/auth/register', [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => '',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'birth_date' => '1990-01-01',
            'phone' => '0612345678',
            'address' => '6 rue Test',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registration_requires_valid_email(): void
    {
        $response = $this->post('/auth/register', [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'not-an-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'birth_date' => '1990-01-01',
            'phone' => '0612345678',
            'address' => '6 rue Test',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registration_requires_unique_email(): void
    {
        User::factory()->create(['email' => 'test@example.com']);

        $response = $this->post('/auth/register', [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'birth_date' => '1990-01-01',
            'phone' => '0612345678',
            'address' => '6 rue Test',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registration_requires_password(): void
    {
        $response = $this->post('/auth/register', [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'test@example.com',
            'password' => '',
            'password_confirmation' => '',
            'birth_date' => '1990-01-01',
            'phone' => '0612345678',
            'address' => '6 rue Test',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_registration_requires_password_confirmation(): void
    {
        $response = $this->post('/auth/register', [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different-password',
            'birth_date' => '1990-01-01',
            'phone' => '0612345678',
            'address' => '6 rue Test',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_registration_requires_minimum_password_length(): void
    {
        $response = $this->post('/auth/register', [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'test@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
            'birth_date' => '1990-01-01',
            'phone' => '0612345678',
            'address' => '6 rue Test',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }
}
