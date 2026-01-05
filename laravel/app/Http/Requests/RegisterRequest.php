<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'birth_date' => ['required', 'date', 'before:today'],
            'phone' => ['required', 'string', 'regex:/^0[1-9][0-9]{8}$/'],
            'address' => ['required', 'string', 'max:500'],
            'is_licensed' => ['boolean'],
            'license_number' => ['required_if:is_licensed,1', 'nullable', 'string', 'max:50'],
            'club_id' => ['required_if:is_licensed,1', 'nullable', 'exists:clubs,id'],
        ];
    }

    /**
     * Get custom error messages for validation rules.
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
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'birth_date.required' => 'La date de naissance est obligatoire.',
            'birth_date.date' => 'La date de naissance doit être une date valide.',
            'birth_date.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.regex' => 'Le numéro de téléphone doit commencer par 0 et contenir 10 chiffres.',
            'address.required' => 'L\'adresse est obligatoire.',
            'license_number.required_if' => 'Le numéro de licence est obligatoire si vous êtes licencié.',
            'club_id.required_if' => 'Le club est obligatoire si vous êtes licencié.',
            'club_id.exists' => 'Le club sélectionné n\'existe pas.',
        ];
    }
}
