<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Register Request
 *
 * Handles validation for new user registration. Validates personal information,
 * contact details, password strength, and optional sports club membership/license data.
 * Ensures password meets security requirements (8+ chars, mixed case, numbers, symbols).
 */
class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Registration is open to all visitors (no pre-authorization required).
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
     * Validates:
     * - Personal info: firstname, lastname, birth_date
     * - Contact info: email (must be unique), phone, address, city, postal_code, country
     * - Security: password (must be confirmed and meet complexity requirements)
     * - Optional membership: license_number and club_id (required if is_licensed is true)
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:vik_user,user_email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'birth_date' => ['required', 'date', 'before:today'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
            'is_licensed' => ['boolean'],
            'license_number' => ['required_if:is_licensed,1', 'nullable', 'string', 'max:50'],
            'club_id' => ['required_if:is_licensed,1', 'nullable', 'exists:vik_club,club_id'],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * Provides French error messages for all validation rules to improve
     * user experience and clarity.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'firstname.required' => 'Le prénom est obligatoire.',
            'firstname.max' => 'Le prénom ne peut pas dépasser :max caractères.',
            'lastname.required' => 'Le nom est obligatoire.',
            'lastname.max' => 'Le nom ne peut pas dépasser :max caractères.',
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'L\'adresse email doit être valide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'birth_date.required' => 'La date de naissance est obligatoire.',
            'birth_date.date' => 'La date de naissance doit être une date valide.',
            'birth_date.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
            'address.required' => 'L\'adresse est obligatoire.',
            'address.max' => 'L\'adresse ne peut pas dépasser :max caractères.',
            'city.required' => 'La ville est obligatoire.',
            'city.max' => 'La ville ne peut pas dépasser :max caractères.',
            'postal_code.required' => 'Le code postal est obligatoire.',
            'postal_code.max' => 'Le code postal ne peut pas dépasser :max caractères.',
            'country.max' => 'Le pays ne peut pas dépasser :max caractères.',
            'license_number.required_if' => 'Le numéro de licence est obligatoire si vous êtes licencié.',
            'club_id.required_if' => 'Le club est obligatoire si vous êtes licencié.',
            'club_id.exists' => 'Le club sélectionné n\'existe pas.',
        ];
    }
}
