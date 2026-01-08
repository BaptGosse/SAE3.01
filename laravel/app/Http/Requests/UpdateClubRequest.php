<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateClubRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'club_postal_code.regex' => 'Le code postal doit contenir 5 caractères (ex: 14000, 2A000, 2B000).',
        ];
    }
}
