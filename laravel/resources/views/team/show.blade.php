@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-6">
        <div class="max-w-6xl mx-auto">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Team Header -->
            <div class="bg-white shadow-md rounded-lg p-6 mb-6 border border-gray-200">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $team->team_name }}</h1>
                        <p class="text-gray-600">Dossard #{{ $team->team_bib_number }}</p>
                    </div>
                    @if(auth()->id() === $team->user_id)
                        <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg text-sm font-medium">
                            Vous êtes capitaine
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm mt-4 pt-4 border-t border-gray-200">
                    <div>
                        <span class="font-semibold text-gray-700">Raid :</span>
                        <p class="text-gray-900">{{ $team->race->raid->raid_name }}</p>
                    </div>
                    <div>
                        <span class="font-semibold text-gray-700">Course :</span>
                        <p class="text-gray-900">{{ $team->race->race_name }}</p>
                    </div>
                    <div>
                        <span class="font-semibold text-gray-700">Date :</span>
                        <p class="text-gray-900">{{ $team->race->race_start->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="font-semibold text-gray-700">Capitaine :</span>
                            <span class="text-gray-900">{{ $team->captain->user_firstname }} {{ $team->captain->user_name }}</span>
                        </div>
                        <div>
                            <span class="font-semibold text-gray-700">Paiement :</span>
                            @if($team->team_is_paid > 0)
                                <span class="ml-2 px-3 py-1 bg-green-100 text-green-700 text-sm rounded-full font-medium">
                                    Payé ({{ $team->team_is_paid }}€)
                                </span>
                            @else
                                <span class="ml-2 px-3 py-1 bg-yellow-100 text-yellow-700 text-sm rounded-full font-medium">
                                    En attente
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ajouter un membre (Captain only) -->
            @if(auth()->id() === $team->user_id)
                <div class="bg-white shadow-md rounded-lg p-6 mb-6 border border-gray-200" x-data="{
                    selectedUser: null,
                    searchQuery: '',
                    searchResults: [],
                    isSearching: false,
                    pps: '',
                    async searchUsers() {
                        if (this.searchQuery.length < 2) {
                            this.searchResults = [];
                            return;
                        }

                        this.isSearching = true;
                        try {
                            const response = await fetch(`/api/teams/search-users?q=${encodeURIComponent(this.searchQuery)}`);
                            this.searchResults = await response.json();
                        } catch (error) {
                            console.error('Erreur lors de la recherche:', error);
                        } finally {
                            this.isSearching = false;
                        }
                    },
                    selectUser(user) {
                        this.selectedUser = user;
                        this.searchQuery = user.name;
                        this.searchResults = [];
                        this.pps = user.pps || '';
                    },
                    clearSelection() {
                        this.selectedUser = null;
                        this.searchQuery = '';
                        this.pps = '';
                        this.searchResults = [];
                    }
                }">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Ajouter un membre à l'équipe</h2>

                    <form action="{{ route('teams.add-member', $team->team_id) }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="user_id" x-model="selectedUser ? selectedUser.id : ''">

                        <!-- Recherche d'utilisateur -->
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rechercher un utilisateur</label>
                            <input type="text"
                                   x-model="searchQuery"
                                   @input.debounce.300ms="searchUsers()"
                                   @focus="if (searchQuery.length >= 2) searchUsers()"
                                   placeholder="Nom, prénom ou email"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843C] focus:border-[#44843C]"
                                   :readonly="selectedUser !== null">

                            <!-- Bouton pour effacer la sélection -->
                            <button type="button"
                                    x-show="selectedUser !== null"
                                    @click="clearSelection()"
                                    class="absolute right-3 top-9 text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>

                            <!-- Résultats de recherche -->
                            <div x-show="searchResults.length > 0 && !selectedUser"
                                 class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                <template x-for="user in searchResults" :key="user.id">
                                    <button type="button"
                                            @click="selectUser(user)"
                                            class="w-full px-4 py-3 text-left hover:bg-gray-50 border-b border-gray-100 last:border-0">
                                        <div class="font-medium text-gray-900" x-text="user.name"></div>
                                        <div class="text-sm text-gray-600" x-text="user.email"></div>
                                        <div class="flex gap-2 mt-1">
                                            <span x-show="user.hasLicense" class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded">Licencié</span>
                                            <span x-show="!user.hasLicense && user.pps" class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded">PPS OK</span>
                                            <span x-show="!user.hasLicense && !user.pps" class="px-2 py-1 bg-yellow-100 text-yellow-700 text-xs rounded">PPS manquant</span>
                                        </div>
                                    </button>
                                </template>
                            </div>

                            <!-- Loading indicator -->
                            <div x-show="isSearching" class="absolute right-3 top-9">
                                <svg class="animate-spin h-5 w-5 text-[#44843C]" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- PPS (si non licencié) -->
                        <div x-show="selectedUser && !selectedUser.hasLicense">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Numéro PPS (optionnel)
                            </label>
                            <input type="text"
                                   name="pps"
                                   x-model="pps"
                                   placeholder="PABC123EFG4"
                                   pattern="^P[A-Z]{3}\d{3}[A-Z]{3}\d$"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843C] focus:border-[#44843C]">
                            <p class="text-xs text-gray-500 mt-1">Le membre pourra ajouter son PPS plus tard si nécessaire</p>
                        </div>

                        <!-- Bouton d'ajout -->
                        <div>
                            <button type="submit"
                                    :disabled="!selectedUser"
                                    class="w-full px-6 py-3 bg-[#44843C] text-white rounded-lg hover:bg-[#2D5C28] font-medium transition disabled:bg-gray-300 disabled:cursor-not-allowed">
                                Ajouter ce membre à l'équipe
                            </button>
                        </div>
                    </form>

                    @error('user_id')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                    @error('pps')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <!-- Alertes PPS manquants -->
            @php
                $missingPps = $team->participants->filter(function($p) {
                    return !$p->hasLicence() && !$p->user_medical_doc_path;
                });
            @endphp

            @if($missingPps->count() > 0)
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">
                                Certificats médicaux manquants ({{ $missingPps->count() }})
                            </h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <p>Les participants suivants doivent ajouter leur numéro PPS avant la course :</p>
                                <ul class="list-disc list-inside mt-1">
                                    @foreach($missingPps as $participant)
                                        <li>{{ $participant->user_firstname }} {{ $participant->user_name }}</li>
                                    @endforeach
                                </ul>
                                <p class="mt-2">
                                    @if(auth()->id() === $team->user_id)
                                        En tant que capitaine, vous pouvez contacter vos coéquipiers pour leur rappeler d'ajouter leur PPS.
                                    @elseif($missingPps->contains('user_id', auth()->id()))
                                        <a href="{{ route('teams.index') }}" class="font-medium underline hover:text-yellow-900">
                                            Cliquez ici pour ajouter votre PPS
                                        </a>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Participants -->
            <div class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">
                    Membres de l'équipe ({{ $team->participants->count() }})
                </h2>

                @if($team->participants->count() > 0)
                    <div class="space-y-3">
                        @foreach($team->participants as $participant)
                            <div class="bg-gray-50 border border-gray-200 px-4 py-3 rounded-lg hover:border-[#44843C] transition">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="font-medium text-gray-900">
                                                {{ $participant->user_firstname }} {{ $participant->user_name }}
                                            </span>
                                            @if($participant->user_id === $team->user_id)
                                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded font-medium">Capitaine</span>
                                            @endif
                                            @if($participant->hasLicence())
                                                <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded font-medium">Licencié</span>
                                            @endif
                                        </div>
                                        <div class="text-sm text-gray-600">{{ $participant->user_email }}</div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if(!$participant->hasLicence())
                                            @if($participant->user_medical_doc_path)
                                                <span class="px-3 py-1 bg-green-100 text-green-700 text-sm rounded-full flex items-center gap-1 font-medium">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    PPS OK
                                                </span>
                                            @else
                                                <span class="px-3 py-1 bg-red-100 text-red-700 text-sm rounded-full flex items-center gap-1 font-medium">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                    PPS manquant
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                </div>

                                {{-- Formulaire PPS pour le capitaine --}}
                                @if(auth()->id() === $team->user_id && !$participant->hasLicence())
                                    <div class="mt-3 pt-3 border-t border-gray-200">
                                        <form action="{{ route('teams.update-member-pps', ['teamId' => $team->team_id, 'userId' => $participant->user_id]) }}" method="POST" class="flex gap-2">
                                            @csrf
                                            <div class="flex-1">
                                                <input type="text"
                                                       name="pps"
                                                       value="{{ $participant->user_medical_doc_path }}"
                                                       placeholder="PABC123EFG4"
                                                       pattern="^P[A-Z]{3}\d{3}[A-Z]{3}\d$"
                                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843C] focus:border-[#44843C] text-sm"
                                                       required>
                                                <p class="text-xs text-gray-500 mt-1">En tant que capitaine, vous pouvez {{ $participant->user_medical_doc_path ? 'modifier' : 'ajouter' }} le PPS de ce membre</p>
                                            </div>
                                            <button type="submit" class="px-4 py-2 bg-[#44843C] text-white rounded-lg hover:bg-[#2D5C28] text-sm font-medium whitespace-nowrap">
                                                {{ $participant->user_medical_doc_path ? 'Mettre à jour' : 'Ajouter PPS' }}
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-gray-600">Aucun membre dans cette équipe pour le moment.</p>
                    </div>
                @endif
            </div>

            <!-- Actions -->
            <div class="mt-6 flex gap-4">
                <a href="{{ route('teams.index') }}" class="px-6 py-3 bg-[#44843C] text-white rounded-lg hover:bg-[#2D5C28] font-medium transition inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Mes équipes
                </a>
                <a href="{{ route('home') }}" class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition">
                    Retour à l'accueil
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
