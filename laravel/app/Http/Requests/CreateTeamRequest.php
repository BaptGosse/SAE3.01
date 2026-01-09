<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Create Team Request
 *
 * Handles validation for team creation. A team captain can create a team for a race,
 * add existing users as participants, and send invitations to non-registered users.
 * Also validates PPS (Prévention et Secours Sportif) numbers for participants without licenses.
 */
class CreateTeamRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Only authenticated users can create teams (they become the team captain).
     *
     * @return bool True if user is authenticated, false otherwise
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Validates:
     * - race_id: Must exist in database
     * - team_name: Required, max 32 characters
     * - participants: Optional array of existing user IDs to add to team
     * - pps: Optional array of PPS numbers (French sports safety certificate numbers)
     *        Format: P + 3 uppercase letters + 3 digits + 3 uppercase letters + 1 digit
     *        Example: PABC123EFG4
     * - invitations: Optional array of invitation data for non-registered users
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'race_id' => ['required', 'integer', 'exists:vik_race,race_id'],
            'team_name' => ['required', 'string', 'max:32'],
            'participants' => ['nullable', 'array'],
            'participants.*' => ['string', 'exists:vik_user,user_id'],
            'pps' => ['nullable', 'array'],
            'pps.*' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    // Only validate format if a value is provided (non-empty)
                    if (! empty($value) && ! preg_match('/^P[A-Z]{3}\d{3}[A-Z]{3}\d$/', $value)) {
                        $fail('Le format du numéro PPS est invalide. Format attendu : PABC123EFG4');
                    }
                },
            ],
            'invitations' => ['nullable', 'array'],
            'invitations.*.firstname' => ['required_with:invitations', 'string', 'max:32'],
            'invitations.*.name' => ['required_with:invitations', 'string', 'max:32'],
            'invitations.*.email' => ['required_with:invitations', 'email', 'max:255'],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * Provides French error messages for all validation rules, including
     * specific guidance for PPS number format.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'race_id.required' => 'La course est obligatoire.',
            'race_id.exists' => 'La course sélectionnée n\'existe pas.',
            'team_name.required' => 'Le nom de l\'équipe est obligatoire.',
            'team_name.max' => 'Le nom de l\'équipe ne peut pas dépasser 32 caractères.',
            'participants.*.exists' => 'Un des participants sélectionnés n\'existe pas.',
            'pps.*.regex' => 'Le format du numéro PPS est invalide. Format attendu : PABC123EFG4',
            'invitations.*.firstname.required_with' => 'Le prénom est obligatoire pour chaque invitation.',
            'invitations.*.name.required_with' => 'Le nom est obligatoire pour chaque invitation.',
            'invitations.*.email.required_with' => 'L\'email est obligatoire pour chaque invitation.',
            'invitations.*.email.email' => 'L\'email doit être valide.',
        ];
    }
}
