@extends('layouts.app')

@section('content')

{{-- Main Container: Uses a gradient background and responsive padding --}}
<div class="bg-gradient-to-br from-[#FDF8F6] via-white to-[#FDF8F6] min-h-screen py-8 px-4">
    <div class="max-w-7xl mx-auto">
        
        {{-- Page Header --}}
        <div class="text-center mb-10">
            <h1 class="text-5xl font-bold text-[#5D4037] mb-3">Mon Profil</h1>
            <p class="text-gray-600">Gérez vos informations et consultez vos performances</p>
        </div>

        {{-- Main Grid Layout: 1 column on mobile, 3 columns on large screens --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Left Column: Personal Information & Edit Form (Takes 1/3 width on LG) --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-8 sticky top-8">
                    
                    {{-- Avatar Section --}}
                    <div class="text-center mb-6">
                        <div class="relative inline-block">
                            {{-- Logic: Display uploaded photo from storage if exists, otherwise use default asset.
                                 The 'onerror' attribute is a fallback safety if the file is missing. --}}
                            <img src="{{ ($user->profile_photo_path) ? asset('storage/' . $user->profile_photo_path) : asset('images/avatar.jpg') }}" 
                                alt="Avatar" 
                                class="w-32 h-32 rounded-full object-cover shadow-xl border-4 border-[#5D4037] mx-auto"
                                onerror="this.onerror=null; this.src='{{ asset('images/default-user.jpg') }}';">
                            {{-- Online status indicator (decorative) --}}
                            <div class="absolute bottom-0 right-0 w-10 h-10 bg-green-500 rounded-full border-4 border-white"></div>
                        </div>
                        <h2 class="mt-4 text-2xl font-bold text-[#5D4037]">{{ $user->user_firstname }} {{ $user->user_name }}</h2>
                        
                        {{-- Visual indicator when the user is in "Edit Mode" --}}
                        @if($isEditing ?? false)
                            <span class="inline-flex items-center gap-1 mt-2 text-sm text-orange-600 font-medium bg-orange-50 px-3 py-1 rounded-full">
                                <span>Mode édition</span>
                            </span>
                        @endif
                    </div>

                    {{-- Main Profile Form: Handles updates via PATCH request --}}
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        {{-- Editable Fields: Only shown when $isEditing is true --}}
                        @if($isEditing ?? false)
                            <div class="space-y-4 mb-6 p-4 bg-gradient-to-br from-orange-50 to-yellow-50 rounded-lg border-2 border-dashed border-orange-300">
                                <div>
                                    <label class="block text-xs font-bold uppercase text-gray-600 mb-1">Prénom</label>
                                    {{-- 'old()' helper retains input value after validation errors --}}
                                    <input type="text" name="user_firstname" value="{{ old('user_firstname', $user->user_firstname) }}" class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#5D4037] focus:border-[#5D4037] transition">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-gray-600 mb-1">Nom</label>
                                    <input type="text" name="user_name" value="{{ old('user_name', $user->user_name) }}" class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#5D4037] focus:border-[#5D4037] transition">
                                </div>
                            </div>
                        @endif

                        <div class="space-y-4 text-sm">
                            {{-- Birth Date Field --}}
                            <div class="pb-3 border-b border-gray-200">
                                <div class="flex items-center gap-2 text-gray-500 mb-1">
                                    <span class="font-semibold text-xs uppercase tracking-wide">Date de naissance</span>
                                </div>
                                {{-- Display current value --}}
                                <p class="text-gray-800 font-medium pl-7">{{ $user->user_birth_date ? $user->user_birth_date->format('d/m/Y') : 'Non renseigné' }}</p>
                                
                                {{-- Input field for editing --}}
                                @if($isEditing ?? false)
                                    <input type="date" name="user_birth_date" value="{{ old('user_birth_date', $user->user_birth_date ? $user->user_birth_date->format('Y-m-d') : '') }}" max="{{ date('Y-m-d') }}" class="mt-2 w-full border-2 border-gray-300 rounded-lg px-2 py-1 text-sm">
                                @endif
                            </div>
                            
                            {{-- Address Field --}}
                            <div class="pb-3 border-b border-gray-200">
                                <div class="flex items-center gap-2 text-gray-500 mb-1">
                                    <span class="font-semibold text-xs uppercase tracking-wide">Adresse complète</span>
                                </div>
                                
                                @if(!($isEditing ?? false))
                                    {{-- READ MODE: Display formatted address --}}
                                    <p class="text-gray-800 font-medium pl-7">
                                        @if($user->user_address || $user->user_postal_code || $user->user_city)
                                            {{ $user->user_address }}
                                            @if($user->user_postal_code || $user->user_city)
                                                <br>
                                                <span class="text-sm">{{ $user->user_postal_code }} {{ $user->user_city }}</span>
                                            @endif
                                            @if($user->user_country)
                                                <br>
                                                <span class="text-sm">{{ $user->user_country }}</span>
                                            @endif
                                        @else
                                            Non renseignée
                                        @endif
                                    </p>
                                @else
                                    {{-- EDIT MODE: Autocomplete Address Input --}}
                                    <div class="relative mt-2">
                                        {{-- Visual input for user searching (not sent directly to DB) --}}
                                        <input type="text"
                                            id="user_address_autocomplete"
                                            value="{{ old('user_address', $user->user_address) }}"
                                            class="w-full border-2 border-gray-300 rounded-lg px-2 py-1 text-sm focus:ring-2 focus:ring-[#5D4037] focus:border-[#5D4037]"
                                            placeholder="Commencez à saisir une adresse..."
                                            autocomplete="off">
                                        <div id="address-suggestions" class="hidden absolute z-50 w-full mt-1 bg-white border-2 border-gray-300 rounded-lg shadow-xl max-h-60 overflow-y-auto"></div>

                                        {{-- Hidden Inputs: These store the actual split data sent to the backend --}}
                                        <input type="hidden" id="user_address" name="user_address" value="{{ old('user_address', $user->user_address) }}">
                                        <input type="hidden" id="user_city" name="user_city" value="{{ old('user_city', $user->user_city) }}">
                                        <input type="hidden" id="user_postal_code" name="user_postal_code" value="{{ old('user_postal_code', $user->user_postal_code) }}">
                                        <input type="hidden" id="user_country" name="user_country" value="{{ old('user_country', $user->user_country) }}">

                                        {{-- Preview of selected address --}}
                                        <div class="mt-2 text-xs text-gray-500 pl-2">
                                            <div id="address-preview" class="hidden">
                                                <span class="font-semibold">Sélectionné:</span>
                                                <div class="mt-1 bg-gray-50 p-2 rounded border border-gray-200">
                                                    <div><span class="font-medium">Rue:</span> <span id="preview-street"></span></div>
                                                    <div><span class="font-medium">Ville:</span> <span id="preview-city"></span></div>
                                                    <div><span class="font-medium">Code postal:</span> <span id="preview-postal"></span></div>
                                                    <div><span class="font-medium">Pays:</span> <span id="preview-country"></span></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Phone Field --}}
                            <div class="pb-3 border-b border-gray-200">
                                <div class="flex items-center gap-2 text-gray-500 mb-1">
                                    <span class="font-semibold text-xs uppercase tracking-wide">Téléphone</span>
                                </div>
                                <p class="text-gray-800 font-medium pl-7">{{ $user->user_phone ?? 'Non renseigné' }}</p>
                                @if($isEditing ?? false)
                                    <input type="tel" id="user_phone" name="user_phone"  value="{{ old('user_phone', $user->user_phone) }}" maxlength="10" pattern="[0-9]{10}" inputmode="numeric" placeholder="Ex: 0601020304" class="mt-2 w-full border-2 border-gray-300 rounded-lg px-2 py-1 text-sm focus:ring-2 focus:ring-[#5D4037] focus:border-[#5D4037]" oninput="this.value = this.value.replace(/[^0-9]/g, ''); if(this.value.length > 10) this.value = this.value.slice(0, 10);" title="Veuillez entrer exactement 10 chiffres">
                                    @error('user_phone')
                                        <span class="text-red-600 text-xs block mt-1">{{ $message }}</span>
                                    @enderror
                                @endif
                            </div>
                            
                            {{-- Email Field (Read-only in display, editable in edit mode) --}}
                            <div class="pb-3 border-b border-gray-200">
                                <div class="flex items-center gap-2 text-gray-500 mb-1">
                                    <span class="font-semibold text-xs uppercase tracking-wide">Email</span>
                                </div>
                                <p class="text-gray-800 font-medium pl-7 break-all">{{ $user->user_email }}</p>
                                @if($isEditing ?? false)
                                    <input type="email" name="user_email" value="{{ old('user_email', $user->user_email) }}" class="mt-2 w-full border-2 border-gray-300 rounded-lg px-2 py-1 text-sm">
                                @endif
                            </div>

                            {{-- License Info --}}
                            @php $userClub = $user->clubs->first(); @endphp
                            
                            <div class="pb-3 border-b border-gray-200">
                                <div class="flex items-center gap-2 text-gray-500 mb-1">
                                    <span class="font-semibold text-xs uppercase tracking-wide">Licence</span>
                                </div>
                                <p class="pl-7">
                                    <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">
                                        {{ $userClub && $userClub->pivot ? $userClub->pivot->memb_license_number : 'Non licencié' }}
                                    </span>
                                </p>
                                @if($isEditing ?? false)
                                    <input type="text" name="license_number" value="{{ old('license_number', $userClub && $userClub->pivot ? $userClub->pivot->memb_license_number : '') }}" class="mt-2 w-full border-2 border-gray-300 rounded-lg px-2 py-1 text-sm" placeholder="N° licence...">
                                @endif
                            </div>
                            
                            {{-- Club Selection --}}
                            <div class="pb-3">
                                <div class="flex items-center gap-2 text-gray-500 mb-1">
                                    <span class="font-semibold text-xs uppercase tracking-wide">Club</span>
                                </div>
                                    @if($isEditing ?? false)
                                    {{-- Dropdown for club selection in edit mode --}}
                                    <select name="club_id" class="mt-2 w-full border-2 border-gray-300 rounded-lg px-2 py-1 text-sm focus:ring-2 focus:ring-[#5D4037] focus:border-[#5D4037]">
                                        <option value="">Aucun club</option>
                                        @foreach($allClubs as $clubOption)
                                            <option value="{{ $clubOption->club_id }}" 
                                                {{ (old('club_id', $userClub?->club_id) == $clubOption->club_id) ? 'selected' : '' }}>
                                                {{ $clubOption->club_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if($userClub && $userClub->pivot)
                                        <div class="mt-2 text-xs">
                                            @if($userClub->pivot->validated_status == 1)
                                                <span class="inline-flex items-center gap-1 text-green-600 font-bold">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    Validé
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-orange-600 font-bold">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    En attente de validation
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                @else
                                    {{-- Display club name and status in read mode --}}
                                    <div class="pl-7">
                                        <p class="text-gray-800 font-medium">{{ $userClub ? $userClub->club_name : "Aucun club affilié" }}</p>
                                        @if($userClub && $userClub->pivot)
                                            <div class="mt-1">
                                                @if($userClub->pivot->validated_status == 1)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                                        Validé
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        En attente de validation
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="mt-8 space-y-3">
                            @if($isEditing ?? false)
                                {{-- Save Changes --}}
                                <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-green-600 to-green-500 text-white rounded-lg font-semibold hover:from-green-700 hover:to-green-600 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                    Enregistrer
                                </button>
                                {{-- Cancel Edit --}}
                                <a href="{{ route('dashboard') }}" class="block w-full py-3 px-4 border-2 border-gray-400 rounded-lg text-gray-700 hover:bg-gray-50 transition font-semibold text-center">
                                    Annuler
                                </a>
                            @else
                                {{-- Enter Edit Mode --}}
                                <a href="{{ route('profile.edit') }}" class="block w-full py-3 px-4 bg-gradient-to-r from-[#5D4037] to-[#5D4037] text-white rounded-lg font-semibold hover:opacity-90 transition text-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                    Modifier mes informations
                                </a>

                                <button type="button" onclick="document.getElementById('logout-form').submit();" class="w-full py-3 px-4 border-2 border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition font-semibold">
                                    Se déconnecter
                                </button>

                                <button type="button" onclick="if(confirm('Attention : Cette action est irréversible. Confirmer la suppression du compte ?')) document.getElementById('delete-form').submit();" class="w-full py-3 px-4 bg-gradient-to-r from-red-600 to-red-500 text-white rounded-lg font-semibold hover:from-red-700 hover:to-red-600 transition shadow-lg hover:shadow-xl">
                                    Supprimer mon compte
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Right Column: Race History (Takes 2/3 width on LG) --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-3xl font-bold text-[#5D4037]">Mes Performances</h2>
                        {{-- Participation Counter --}}
                        <span class="bg-[#5D4037] text-white px-4 py-2 rounded-full text-sm font-semibold">
                            {{ $participations->flatten()->count() }} participations
                        </span>
                    </div>

                    @if($participations->isEmpty())
                        <div class="text-center py-20">
                            <p class="text-xl text-gray-500 font-medium">Aucune participation pour le moment</p>
                            <p class="text-gray-400 mt-2">Inscrivez-vous à votre première course !</p>
                        </div>
                    @else
                        <div class="space-y-8">
                            {{-- Iterate through each Raid (grouped participations) --}}
                            @foreach($participations as $raidId => $teams)
                                @php
                                    $firstTeam = $teams->first();
                                    $raid = $firstTeam->race->raid ?? null;
                                @endphp

                                {{-- Raid Card Container --}}
                                <div class="border-2 border-gray-200 rounded-xl overflow-hidden hover:border-[#5D4037] transition-all duration-300 hover:shadow-xl">
                                    
                                    {{-- Raid Header --}}
                                    <div class="bg-gradient-to-r from-[#5D4037] via-[#5D4037] to-[#5D4037] text-white px-6 py-5">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <div class="mb-2">
                                                    <h3 class="text-2xl font-bold">{{ $raid->raid_name ?? 'Raid inconnu' }}</h3>
                                                </div>
                                                @if($raid)
                                                    <div class="flex flex-wrap gap-4 text-sm text-gray-200">
                                                        <span>{{ $raid->raid_address }}</span>
                                                        <span>•</span>
                                                        <span>{{ \Carbon\Carbon::parse($raid->raid_start)->format('d/m/Y') }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="bg-white text-[#5D4037] px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                                {{ $teams->count() }} course{{ $teams->count() > 1 ? 's' : '' }}
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Teams / Races Table for this Raid --}}
                                    <div class="overflow-x-auto">
                                        <table class="w-full">
                                            <thead class="bg-gray-50 border-b-2 border-gray-200">
                                                <tr>
                                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Course</th>
                                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Équipe</th>
                                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Points</th>
                                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Temps</th>
                                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Rang</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-200">
                                                @foreach($teams as $team)
                                                <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 transition-all duration-200">
                                                    <td class="px-6 py-4">
                                                        <div class="font-bold text-gray-900">{{ $team->race->race_name ?? 'Course introuvable' }}</div>
                                                        <div class="text-xs mt-1">
                                                            <span class="inline-block bg-gray-200 text-gray-700 px-2 py-0.5 rounded-full font-medium">
                                                                {{ $team->race->race_difficulty ?? '' }}
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <span class="font-semibold text-gray-800">{{ $team->team_name ?? 'Équipe introuvable' }}</span>
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-md">
                                                            {{ $team->team_total_point ?? 0 }} pts
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <span class="font-mono text-sm text-gray-700 font-semibold">{{ $team->formatted_time ?? '00:00:00' }}</span>
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        {{-- Ranking Medals Logic --}}
                                                        @if($team->rank == 1)
                                                            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-gradient-to-br from-yellow-400 via-yellow-500 to-yellow-600 text-white font-bold text-xl shadow-xl transform hover:scale-110 transition-transform">
                                                                1
                                                            </div>
                                                        @elseif($team->rank == 2)
                                                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-gray-300 to-gray-400 text-gray-800 font-bold text-lg shadow-lg">
                                                                2
                                                            </div>
                                                        @elseif($team->rank == 3)
                                                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-orange-400 to-orange-500 text-white font-bold text-lg shadow-lg">
                                                                3
                                                            </div>
                                                        @else
                                                            <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 text-gray-600 font-bold text-base border-2 border-gray-300">
                                                                {{ $team->rank }}
                                                            </div>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Hidden Forms for Security Actions (Logout & Delete) --}}
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
    <form id="delete-form" action="{{ route('profile.destroy') }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
</div>

{{-- Scripts are only loaded if we are in Edit Mode --}}
@if($isEditing ?? false)
<script>
// Prevent form submission if phone number is invalid
document.querySelector('form').addEventListener('submit', function(e) {
    const phoneInput = document.getElementById('user_phone');
    if (phoneInput && phoneInput.value) {
        const phone = phoneInput.value;
        if (!/^\d{10}$/.test(phone)) {
            e.preventDefault();
            alert('Le numéro de téléphone doit contenir exactement 10 chiffres.');
            phoneInput.focus();
            return false;
        }
    }
});

// Address Autocomplete Logic
document.addEventListener('DOMContentLoaded', function() {
    const addressAutocomplete = document.getElementById('user_address_autocomplete');
    const suggestionsContainer = document.getElementById('address-suggestions');
    const addressPreview = document.getElementById('address-preview');

    // Hidden inputs that will store the split address data for the database
    const streetInput = document.getElementById('user_address');
    const cityInput = document.getElementById('user_city');
    const postalCodeInput = document.getElementById('user_postal_code');
    const countryInput = document.getElementById('user_country');

    // Preview elements in the UI
    const previewStreet = document.getElementById('preview-street');
    const previewCity = document.getElementById('preview-city');
    const previewPostal = document.getElementById('preview-postal');
    const previewCountry = document.getElementById('preview-country');

    let debounceTimer;

    if (!addressAutocomplete) return;

    // Handle typing with debounce to avoid too many API calls
    addressAutocomplete.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = this.value.trim();

        if (query.length < 3) {
            suggestionsContainer.classList.add('hidden');
            return;
        }

        debounceTimer = setTimeout(() => {
            fetchAddressSuggestions(query);
        }, 300); // Wait 300ms after last keystroke
    });

    // Close suggestions dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!addressAutocomplete.contains(e.target) && !suggestionsContainer.contains(e.target)) {
            suggestionsContainer.classList.add('hidden');
        }
    });

    // Fetch address data from the French Government API (api-adresse.data.gouv.fr)
    async function fetchAddressSuggestions(query) {
        try {
            const response = await fetch(`https://api-adresse.data.gouv.fr/search/?q=${encodeURIComponent(query)}&limit=5`);
            const data = await response.json();

            if (data.features && data.features.length > 0) {
                displaySuggestions(data.features);
            } else {
                suggestionsContainer.classList.add('hidden');
            }
        } catch (error) {
            console.error('Erreur lors de la récupération des adresses:', error);
            suggestionsContainer.classList.add('hidden');
        }
    }

    // Render the dropdown list of suggestions
    function displaySuggestions(features) {
        suggestionsContainer.innerHTML = '';
        suggestionsContainer.classList.remove('hidden');

        features.forEach(feature => {
            const div = document.createElement('div');
            div.className = 'px-4 py-3 hover:bg-[#5D4037] hover:text-white cursor-pointer transition-colors border-b border-gray-100 last:border-b-0';

            const props = feature.properties;

            div.innerHTML = `
                <div class="font-semibold text-sm">${props.label}</div>
                ${props.context ? `<div class="text-xs opacity-75 mt-1">${props.context}</div>` : ''}
            `;

            div.addEventListener('click', function() {
                selectAddress(feature);
            });

            suggestionsContainer.appendChild(div);
        });
    }

    // Populate hidden fields and preview when an address is selected
    function selectAddress(feature) {
        const props = feature.properties;

        // Construct street address (Number + Street name)
        let street = '';
        if (props.housenumber) {
            street = props.housenumber + ' ';
        }
        if (props.street) {
            street += props.street;
        } else if (props.name) {
            street += props.name;
        }

        // Fill hidden inputs
        streetInput.value = street.trim();
        cityInput.value = props.city || '';
        postalCodeInput.value = props.postcode || '';
        countryInput.value = 'France'; // API defaults to France

        // Update visual input
        addressAutocomplete.value = props.label;

        // Update preview section
        previewStreet.textContent = street.trim() || 'Non défini';
        previewCity.textContent = props.city || 'Non défini';
        previewPostal.textContent = props.postcode || 'Non défini';
        previewCountry.textContent = 'France';
        addressPreview.classList.remove('hidden');

        // Close dropdown
        suggestionsContainer.classList.add('hidden');
    }

    // If pre-filled data exists (e.g., from DB), show the preview immediately
    if (streetInput.value || cityInput.value || postalCodeInput.value) {
        previewStreet.textContent = streetInput.value || 'Non défini';
        previewCity.textContent = cityInput.value || 'Non défini';
        previewPostal.textContent = postalCodeInput.value || 'Non défini';
        previewCountry.textContent = countryInput.value || 'France';
        addressPreview.classList.remove('hidden');
    }
});
</script>
@endif

@endsection