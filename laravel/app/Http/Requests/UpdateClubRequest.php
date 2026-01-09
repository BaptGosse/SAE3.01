<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Update Club Request
 *
 * Handles validation and authorization for updating club information.
 * Only the club owner (club manager who created the club) can update club details.
 * Validates club name, address, postal code (French format), contact info, and website URL.
 */
class UpdateClubRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Authorization requirements:
     * - User must be authenticated
     * - User must have the club manager role
     * - User must be the owner of the specific club being updated
     *
     * The club model is automatically injected via route model binding.
     *
     * @return bool True if user is authorized to update this club, false otherwise
     */
    public function authorize(): bool
    {
        // The club is injected via route model binding.
        $club = $this->route('club');

        // Check if the authenticated user is a club manager and owns this specific club.
        return Auth::check() && Auth::user()->isClubManager() && $club && Auth::user()->ownsClub($club);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Validates:
     * - club_name: Required, max 255 characters
     * - club_address: Optional, max 255 characters
     * - club_postal_code: Optional, must match French postal code format (5 digits or Corsica format)
     * - club_contact_info: Optional contact information, max 255 characters
     * - club_website: Optional, must be a valid URL, max 255 characters
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'club_name' => ['required', 'string', 'max:255'],
            'club_address' => ['nullable', 'string', 'max:255'],
            'club_postal_code' => ['nullable', 'regex:/^([0-9]{5}|2[AB][0-9]{3})$/i'],
            'club_contact_info' => ['nullable', 'string', 'max:255'],
            'club_website' => ['nullable', 'string', 'url', 'max:255'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * Provides a custom French error message for the postal code regex validation,
     * explaining the expected format (standard 5 digits or Corsican format 2A/2B).
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'club_postal_code.regex' => 'Le code postal doit contenir 5 caractères (ex: 14000, 2A000, 2B000).',
        ];
    }
}
