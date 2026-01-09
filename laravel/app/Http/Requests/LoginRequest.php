<?php

namespace App\Http\Requests;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Login Request
 *
 * Handles validation and authentication for user login attempts.
 * Includes rate limiting protection to prevent brute force attacks
 * (maximum 5 attempts per email/IP combination).
 */
class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Login requests are always authorized (no pre-authorization required).
     *
     * @return bool Always returns true
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Validates email format and ensures password is provided.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * Provides French error messages for better user experience.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'L\'adresse email doit être valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * This method:
     * 1. Checks rate limiting to prevent brute force attacks
     * 2. Maps form fields to database columns (email -> user_email)
     * 3. Attempts authentication with "remember me" option
     * 4. Records failed attempts or clears rate limit on success
     *
     * @throws \Illuminate\Validation\ValidationException If authentication fails or rate limit exceeded
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Map form email field to custom database column user_email
        $credentials = [
            'user_email' => $this->email,
            'password' => $this->password,
        ];

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'Ces identifiants ne correspondent pas à nos enregistrements.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * Checks if the user has exceeded the maximum number of login attempts (5)
     * within the rate limit window. If exceeded, triggers a Lockout event and
     * throws a validation exception with the remaining wait time.
     *
     * @throws \Illuminate\Validation\ValidationException If rate limit exceeded
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "Trop de tentatives de connexion. Veuillez réessayer dans {$seconds} secondes.",
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     *
     * Creates a unique key combining the email address and IP address
     * to track login attempts per user per location.
     *
     * @return string Throttle key in format "email|ip"
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
