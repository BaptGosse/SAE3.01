@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Gestion du club : {{ $club->club_name }}
            </h1>
            <p class="text-gray-600 mt-1">Gérez les informations de votre club et les adhésions.</p>
        </div>
    </div>

    {{-- 
        Club Information Form 
        This form acts as a "Dual View":
        1. View Mode: Displays static text.
        2. Edit Mode: Displays input fields if $isEditing is true.
    --}}
    <form action="{{ route('club.members.update', $club) }}" method="POST" class="bg-white rounded-xl shadow-md p-6 mb-8">
        @csrf
        @method('PATCH') {{-- Method spoofing for RESTful update --}}

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-900">Informations du Club</h2>
            {{-- Toggle Edit Mode: Reloads the page with $isEditing = true via the controller --}}
            @if(!($isEditing ?? false))
                <a href="{{ route('club.members.edit', $club) }}" class="text-blue-600 hover:text-blue-900 font-semibold">Modifier</a>
            @endif
        </div>

        @if($isEditing ?? false)
            <div class="p-4 bg-green-50 border-l-4 border-green-400 mb-6">
                <p class="font-bold text-green-800">Mode édition</p>
                <p class="text-sm text-green-700">Vous pouvez maintenant modifier les informations du club.</p>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700">
            {{-- Name Field --}}
            <div>
                <label for="club_name" class="block text-sm font-medium text-gray-700">Nom du club</label>
                @if($isEditing ?? false)
                    {{-- old() helper ensures input persistence if validation fails --}}
                    <input type="text" name="club_name" id="club_name" value="{{ old('club_name', $club->club_name) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                @else
                    <p class="mt-1 font-semibold">{{ $club->club_name }}</p>
                @endif
            </div>
            {{-- Address Field --}}
            <div>
                <label for="club_address" class="block text-sm font-medium text-gray-700">Adresse</label>
                @if($isEditing ?? false)
                    <input type="text" name="club_address" id="club_address" value="{{ old('club_address', $club->club_address) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @else
                    <p class="mt-1">{{ $club->club_address ?? 'Non spécifiée' }}</p>
                @endif
            </div>
            {{-- Postal Code Field with specific validation logic in JS below --}}
            <div>
                <label for="club_postal_code" class="block text-sm font-medium text-gray-700">Code Postal</label>
                @if($isEditing ?? false)
                    <input type="text" name="club_postal_code" id="club_postal_code" value="{{ old('club_postal_code', $club->club_postal_code) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('club_postal_code') border-red-500 @enderror" maxlength="5">
                    <p id="postal_code_error" class="text-red-500 text-sm mt-1 hidden">Le code postal doit contenir 5 caractères (ex: 14000, 22000, 2A000)</p>
                    @error('club_postal_code')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                @else
                    <p class="mt-1">{{ $club->club_postal_code ?? 'Non spécifié' }}</p>
                @endif
            </div>
            {{-- Contact Field --}}
            <div>
                <label for="club_contact_info" class="block text-sm font-medium text-gray-700">Contact</label>
                @if($isEditing ?? false)
                    <input type="text" name="club_contact_info" id="club_contact_info" value="{{ old('club_contact_info', $club->club_contact_info) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @else
                    <p class="mt-1">{{ $club->club_contact_info ?? 'Non spécifié' }}</p>
                @endif
            </div>
            {{-- Website Field --}}
            <div>
                <label for="club_website" class="block text-sm font-medium text-gray-700">Site Web</label>
                @if($isEditing ?? false)
                    <input type="url" name="club_website" id="club_website" value="{{ old('club_website', $club->club_website) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="https://exemple.com">
                @else
                    <p class="mt-1">
                        @if($club->club_website)
                            <a href="{{ $club->club_website }}" target="_blank" class="text-blue-600 hover:text-blue-800 underline">{{ $club->club_website }}</a>
                        @else
                            Non spécifié
                        @endif
                    </p>
                @endif
            </div>
        </div>

        {{-- Form Actions (Save/Cancel) --}}
        @if($isEditing ?? false)
            <div class="flex justify-end mt-6 space-x-4">
                <a href="{{ route('club.members.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">Annuler</a>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">Enregistrer</button>
            </div>
        @endif
    </form>

    {{-- 
        PENDING MEMBERS SECTION
        Displays users who requested to join but are not yet validated.
    --}}
    <h2 class="text-2xl font-bold text-gray-900 mb-4">Demandes en attente</h2>
    
    {{-- Empty State Check --}}
    @if ($pendingMembers->isEmpty())
        <div class="bg-gray-50 rounded-xl p-12 text-center mb-8">
            <h3 class="text-xl font-bold text-gray-700 mb-2">Aucune demande en attente</h3>
            <p class="text-gray-600">Il n'y a actuellement aucune demande d'adhésion en attente pour votre club.</p>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N° de licence</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($pendingMembers as $member)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $member->user->user_firstname }} {{ $member->user->user_name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $member->user->user_email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $member->memb_license_number ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    {{-- Approve Action: Uses PATCH method --}}
                                    <form action="{{ route('club.members.approve', $member->user) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-green-600 hover:text-green-900 mr-3 font-bold">Approuver</button>
                                    </form>
                                    {{-- Reject Action: Uses DELETE method --}}
                                    <form action="{{ route('club.members.reject', $member->user) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir rejeter ce membre ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Rejeter</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- 
        VALIDATED MEMBERS & STATS SECTION
        Split view: Validated members list (Left) and Club statistics (Right).
    --}}
    <div class="mt-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Validated Members List (Takes 2/3 of width) --}}
            <div class="lg:col-span-2">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Membres validés ({{ $validatedMembers->count() }})</h2>
                @if ($validatedMembers->isEmpty())
                     <div class="bg-gray-50 rounded-xl p-12 text-center h-full flex flex-col justify-center">
                        <h3 class="text-xl font-bold text-gray-700 mb-2">Aucun membre validé</h3>
                        <p class="text-gray-600">Votre club ne compte encore aucun membre validé.</p>
                    </div>
                @else
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N° de licence</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($validatedMembers as $member)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $member->user->user_firstname }} {{ $member->user->user_name }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $member->user->user_email }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $member->memb_license_number ?? 'N/A' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                {{-- Remove Member Action --}}
                                                <form action="{{ route('club.members.reject', $member->user) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce membre du club ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Supprimer</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Raid Statistics Sidebar (Takes 1/3 of width) --}}
            <div class="lg:col-span-1">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Statistiques des Raids</h2>
                <div class="bg-white rounded-xl shadow-md p-6">
                    @if ($raidCount > 0)
                        <div class="grid grid-cols-2 gap-4 text-center mb-6">
                            <div>
                                <p class="text-3xl font-bold text-blue-600">{{ $raidCount }}</p>
                                <p class="text-sm text-gray-600">Raid(s) organisé(s)</p>
                            </div>
                            <div>
                                <p class="text-3xl font-bold text-blue-600">{{ $averageParticipants }}</p>
                                <p class="text-sm text-gray-600">Moyenne de participants / raid</p>
                            </div>
                        </div>

                        <h3 class="text-lg font-bold text-gray-800 mb-3">Historique des raids</h3>
                        <ul class="space-y-3">
                            {{-- Limit display to the last 5 raids using collection method take() --}}
                            @foreach ($clubRaids->take(5) as $raid)
                                <li class="flex justify-between items-center text-sm">
                                    <span class="font-semibold text-gray-700">{{ $raid->raid_name }}</span>
                                    <span class="text-gray-500">{{ $raid->raid_start->format('d/m/Y') }} - {{ $raid->raid_end->format('d/m/Y') }}</span>
                                </li>
                            @endforeach
                        </ul>
                        @if ($clubRaids->count() > 5)
                            <p class="text-xs text-gray-500 mt-3 text-center">et {{ $clubRaids->count() - 5 }} autre(s)...</p>
                        @endif
                    @else
                        <div class="text-center">
                            <h3 class="text-lg font-bold text-gray-700 mb-2">Aucun raid organisé</h3>
                            <p class="text-sm text-gray-600">Votre club n'a pas encore organisé de raid.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Navigation Footer --}}
    <div class="mt-8">
        <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900 transition flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left">
                <path d="m12 19-7-7 7-7"/>
                <path d="M19 12H5"/>
            </svg>
            Retour à l'accueil
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const clubForm = document.querySelector('form[action*="club.members.update"]');
    const postalCodeInput = document.getElementById('club_postal_code');
    const postalCodeError = document.getElementById('postal_code_error');

    if (clubForm && postalCodeInput) {
        // Real-time validation
        postalCodeInput.addEventListener('input', function() {
            validatePostalCode();
        });

        // Validation on blur
        postalCodeInput.addEventListener('blur', function() {
            validatePostalCode();
        });

        // Validation on submit
        clubForm.addEventListener('submit', function(event) {
            if (!validatePostalCode()) {
                event.preventDefault();
                postalCodeInput.focus();
                return false;
            }
        });

        /**
         * Validates French Postal Codes
         * Accepts: Standard 5 digits (e.g., 75001) OR Corsican codes (2A000, 2B000)
         */
        function validatePostalCode() {
            const value = postalCodeInput.value.trim().toUpperCase();
            const postalCodeRegex = /^([0-9]{5}|2[AB][0-9]{3})$/;

            if (value === '') {
                // Empty is valid if the field is nullable
                postalCodeInput.classList.remove('border-red-500');
                postalCodeError.classList.add('hidden');
                return true;
            }

            if (!postalCodeRegex.test(value)) {
                // Invalid state
                postalCodeInput.classList.add('border-red-500');
                postalCodeError.classList.remove('hidden');
                return false;
            }

            // Valid state
            postalCodeInput.classList.remove('border-red-500');
            postalCodeError.classList.add('hidden');
            return true;
        }
    }
});
</script>

@endsection