@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-6 md:py-12">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="max-w-6xl mx-auto">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Alerte si équipe invalide (inscriptions closes ET incomplète) -->
            @if($team->isInvalid())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">
                                Équipe invalide - Inscription annulée
                            </h3>
                            <div class="mt-2 text-sm text-red-700">
                                <p>Les inscriptions pour ce raid sont clôturées et votre équipe ne compte pas assez de participants.</p>
                                <p class="mt-1"><strong>Participants actuels :</strong> {{ $team->participants->count() }} / {{ $team->race->race_min_participant ?? 1 }} minimum requis</p>
                                <p class="mt-1">Cette équipe ne pourra pas être validée le jour J.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($team->isRegistrationClosed() && $team->isComplete())
                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-green-800">
                                Équipe validée - Prête pour le jour J
                            </h3>
                            <div class="mt-2 text-sm text-green-700">
                                <p>Les inscriptions sont clôturées et votre équipe est complète. Vous pouvez participer à la course !</p>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif(!$team->isComplete())
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">
                                Équipe incomplète
                            </h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <p>Votre équipe ne compte pas encore le nombre minimum de participants requis.</p>
                                <p class="mt-1"><strong>Participants actuels :</strong> {{ $team->participants->count() }} / {{ $team->race->race_min_participant ?? 1 }} minimum requis</p>
<<<<<<< HEAD
                                @if($team->race->race_max_participant_team)
                                    <p class="mt-1"><strong>Maximum autorisé :</strong> {{ $team->race->race_max_participant_team }} participants</p>
                                @endif
=======
>>>>>>> origin/stable
                                @if(!$team->isRegistrationClosed())
                                    <p class="mt-1">Vous pouvez encore ajouter des membres avant la clôture des inscriptions.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

<<<<<<< HEAD
            <!-- Alerte équipe pleine -->
            @if($team->race->race_max_participant_team && $team->participants->count() >= $team->race->race_max_participant_team)
                <div class="bg-orange-50 border-l-4 border-orange-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-orange-800">
                                Équipe complète
                            </h3>
                            <div class="mt-2 text-sm text-orange-700">
                                <p>Votre équipe a atteint le nombre maximum de participants autorisé.</p>
                                <p class="mt-1"><strong>Participants :</strong> {{ $team->participants->count() }} / {{ $team->race->race_max_participant_team }} maximum</p>
                                <p class="mt-1">Vous ne pouvez plus ajouter de membres à cette équipe.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

=======
>>>>>>> origin/stable
            <!-- Team Header -->
            <div class="bg-white shadow-md rounded-lg p-4 sm:p-6 mb-4 sm:mb-6 border border-gray-200">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-4 sm:mb-6">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 mb-2">
                            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 truncate">{{ $team->team_name }}</h1>
                            @if(auth()->id() === $team->user_id)
                                <span class="px-3 py-1.5 bg-[#44843c]/10 text-[#44843c] rounded-lg text-sm font-medium w-fit">
                                    Responsable
                                </span>
                            @endif
                        </div>
                        <p class="text-gray-600 flex items-center gap-2 text-sm sm:text-base">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            Dossard #{{ $team->team_bib_number }}
                        </p>
                    </div>
<<<<<<< HEAD
                    <div class="flex-shrink-0 flex flex-col items-end gap-2">
=======
                    <div class="flex-shrink-0">
>>>>>>> origin/stable
                        @if($team->team_is_paid > 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-100 text-green-700 text-xs sm:text-sm rounded-lg font-medium w-full sm:w-auto justify-center">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span class="whitespace-nowrap">Payé ({{ $team->team_is_paid }}€)</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-yellow-100 text-yellow-700 text-xs sm:text-sm rounded-lg font-medium w-full sm:w-auto justify-center">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="whitespace-nowrap">Paiement en attente</span>
                            </span>
                        @endif
<<<<<<< HEAD
                        @if($team->race->race_licprice)
                            <span class="text-xs sm:text-sm text-gray-600 font-medium">
                                Prix : {{ number_format($team->race->race_licprice, 2) }}€
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Info paiement -->
                @if($team->team_is_paid == 0)
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-3 sm:p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-blue-800">Information de paiement</h3>
                                <div class="mt-2 text-xs sm:text-sm text-blue-700">
                                    <p>Le paiement de l'inscription devra être effectué <strong>le jour de la course</strong> par le responsable d'équipe auprès des organisateurs.</p>
                                    @if($team->race->race_licprice)
                                        <p class="mt-1"><strong>Montant à prévoir :</strong> {{ number_format($team->race->race_licprice, 2) }}€</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

=======
                    </div>
                </div>

>>>>>>> origin/stable
                <!-- Informations du Raid et de la Course -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mb-4 p-3 sm:p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                            <span class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Raid</span>
                        </div>
                        <p class="text-base sm:text-lg font-bold text-gray-900 break-words">{{ $team->race->raid->raid_name }}</p>
                        <p class="text-xs sm:text-sm text-gray-600 mt-1">
                            Du {{ $team->race->raid->raid_start->format('d/m/Y') }} au {{ $team->race->raid->raid_end->format('d/m/Y') }}
                        </p>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Course</span>
                        </div>
                        <p class="text-base sm:text-lg font-bold text-gray-900 break-words">{{ $team->race->race_name }}</p>
                        <p class="text-xs sm:text-sm text-gray-600 mt-1">
                            {{ $team->race->race_start->format('d/m/Y à H:i') }}
                        </p>
                    </div>
                </div>

                <!-- Responsable d'équipe -->
                <div class="pt-3 sm:pt-4 border-t border-gray-200">
                    <div class="flex items-center gap-2 mb-1">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="text-xs uppercase tracking-wider text-gray-500 font-semibold">Responsable de l'équipe</span>
                    </div>
                    <div class="text-sm sm:text-base text-gray-900 mt-1 ml-0 sm:ml-7">
                        <p class="font-medium">{{ $team->captain->user_firstname }} {{ $team->captain->user_name }}</p>
                        <p class="text-gray-500 text-xs sm:text-sm break-all">{{ $team->captain->user_email }}</p>
                    </div>
                </div>
            </div>

            <!-- Layout en colonnes : Ajout membre + Liste membres -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-4 sm:mb-6">
                <!-- Colonne gauche : Ajouter un membre (Responsable uniquement) -->
<<<<<<< HEAD
                @if(auth()->id() === $team->user_id && !($team->race->race_max_participant_team && $team->participants->count() >= $team->race->race_max_participant_team))
=======
                @if(auth()->id() === $team->user_id)
>>>>>>> origin/stable
                    <div class="bg-white shadow-md rounded-lg border border-gray-200" x-data="{
                    selectedUser: null,
                    searchQuery: '',
                    searchResults: [],
                    showResults: false,
                    isSearching: false,
                    pps: '',
                    raceId: {{ $team->race->race_id }},

                    async searchUsers() {
                        if (this.searchQuery.length < 2) {
                            this.searchResults = [];
                            this.showResults = false;
                            return;
                        }

                        this.isSearching = true;
                        try {
                            const response = await fetch(`/api/teams/search-users?q=${encodeURIComponent(this.searchQuery)}&race_id=${this.raceId}`, {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                }
                            });

                            if (!response.ok) {
                                console.error('HTTP error! status:', response.status);
                                this.searchResults = [];
                                this.showResults = false;
                                return;
                            }

                            const data = await response.json();
                            this.searchResults = Array.isArray(data) ? data : [];
                            this.showResults = true;
                            console.log('Résultats trouvés:', this.searchResults.length);
                        } catch (error) {
                            console.error('Erreur lors de la recherche:', error);
                            this.searchResults = [];
                            this.showResults = false;
                        } finally {
                            this.isSearching = false;
                        }
                    },

                    selectUser(user) {
                        // Bloquer si déjà participant ou conflit d'horaire
                        if (user.isAlreadyParticipant) {
                            alert('⚠️ Cette personne est déjà inscrite en tant que participant à cette course.\\n\\nElle ne peut pas rejoindre une autre équipe.');
                            return;
                        }

<<<<<<< HEAD
                        // Vérifier si non éligible (non-licencié pour course avec puce ou compétition)
                        if (user.notEligible) {
                            alert(`⚠️ Impossible d'ajouter ${user.name}.\\n\\n${user.notEligibleReason}.\\nSeuls les membres licenciés peuvent participer à cette course.`);
                            return;
                        }

=======
>>>>>>> origin/stable
                        if (user.hasScheduleConflict) {
                            const conflictDetails = user.conflictingRaces.map(r => `${r.name} (${r.start} - ${r.end})`).join('\\n');
                            alert(`⚠️ Cette personne a un conflit d'horaires avec :\\n\\n${conflictDetails}`);
                            return;
                        }

                        // Sélectionner l'utilisateur
                        this.selectedUser = user;
                        this.searchQuery = '';
                        this.searchResults = [];
                        this.showResults = false;
                        this.pps = user.pps || '';

                        console.log('Utilisateur sélectionné:', user);
                    },

                    clearSelection() {
                        this.selectedUser = null;
                        this.searchQuery = '';
                        this.pps = '';
                        this.searchResults = [];
                        this.showResults = false;
                    }
                }">
                    <div class="bg-[#44843c] text-white px-4 sm:px-6 py-3 sm:py-4 rounded-t-lg">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            <h2 class="text-lg sm:text-xl font-semibold">Ajouter un membre</h2>
                        </div>
                        <p class="text-xs sm:text-sm text-green-100 mt-1">Recherchez et ajoutez un participant à votre équipe</p>
                    </div>

                    <form action="{{ route('teams.add-member', $team->team_id) }}" method="POST" class="p-4 sm:p-6 space-y-4">
                        @csrf
                        <input type="hidden" name="user_id" x-bind:value="selectedUser ? selectedUser.id : ''" required>

                        <!-- Recherche d'utilisateur -->
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    Rechercher un participant
                                </span>
                            </label>

                            <!-- Champ de recherche (masqué si utilisateur sélectionné) -->
                            <div x-show="!selectedUser" class="relative">
                                <input type="text"
                                       x-model="searchQuery"
                                       @input.debounce.300ms="searchUsers()"
                                       @focus="if (searchQuery.length >= 2) searchUsers()"
                                       placeholder="Nom, prénom ou email..."
                                       class="w-full px-4 py-2.5 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] focus:outline-none">

                                <!-- Loading indicator -->
                                <div x-show="isSearching" class="absolute right-3 top-2.5">
                                    <svg class="animate-spin h-5 w-5 text-[#44843c]" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>

                                <!-- Résultats de recherche -->
                                <div x-show="showResults && searchResults.length > 0"
                                     @click.away="showResults = false"
                                     class="absolute z-20 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                    <template x-for="user in searchResults" :key="user.id">
                                        <button type="button"
                                                @click="selectUser(user)"
                                                :disabled="user.isAlreadyParticipant || user.hasScheduleConflict"
                                                :class="user.isAlreadyParticipant || user.hasScheduleConflict ? 'cursor-not-allowed bg-red-50 opacity-75' : 'hover:bg-[#e8f5e8] cursor-pointer'"
                                                class="w-full px-4 py-3 text-left border-b border-gray-100 last:border-0 transition">
                                            <div class="font-medium" :class="user.isAlreadyParticipant || user.hasScheduleConflict ? 'text-red-700' : 'text-gray-900'" x-text="user.name"></div>
                                            <div class="text-sm" :class="user.isAlreadyParticipant || user.hasScheduleConflict ? 'text-red-600' : 'text-gray-600'" x-text="user.email"></div>
                                            <div class="flex gap-2 mt-1.5 flex-wrap">
                                                <span x-show="user.isAlreadyParticipant" class="px-2 py-0.5 bg-red-100 text-red-700 text-xs rounded font-medium">❌ Déjà participant</span>
                                                <span x-show="user.hasScheduleConflict && !user.isAlreadyParticipant" class="px-2 py-0.5 bg-red-100 text-red-700 text-xs rounded font-medium">❌ Conflit d'horaires</span>
                                                <span x-show="!user.isAlreadyParticipant && !user.hasScheduleConflict && user.hasLicense" class="px-2 py-0.5 bg-[#44843c]/10 text-[#44843c] text-xs rounded font-medium">✓ Licencié</span>
                                                <span x-show="!user.isAlreadyParticipant && !user.hasScheduleConflict && !user.hasLicense && user.pps" class="px-2 py-0.5 bg-[#44843c]/10 text-[#44843c] text-xs rounded">PPS OK</span>
                                                <span x-show="!user.isAlreadyParticipant && !user.hasScheduleConflict && !user.hasLicense && !user.pps" class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs rounded">⚠️ PPS manquant</span>
                                            </div>
                                        </button>
                                    </template>
                                </div>

                                <!-- Message aucun résultat -->
                                <div x-show="showResults && searchResults.length === 0 && !isSearching && searchQuery.length >= 2"
                                     @click.away="showResults = false"
                                     class="absolute z-20 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg p-4">
                                    <p class="text-gray-500 text-sm text-center">Aucun utilisateur trouvé</p>
                                </div>
                            </div>

                            <!-- Carte utilisateur sélectionné -->
                            <div x-show="selectedUser" class="bg-green-50 border-2 border-[#44843c] rounded-lg p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <svg class="w-5 h-5 text-[#44843c] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <span class="text-sm font-semibold text-[#44843c]">Participant sélectionné</span>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900" x-text="selectedUser ? selectedUser.name : ''"></p>
                                            <p class="text-sm text-gray-600" x-text="selectedUser ? selectedUser.email : ''"></p>
                                            <div class="flex gap-2 mt-2 flex-wrap">
                                                <span x-show="selectedUser && selectedUser.hasLicense" class="px-2 py-1 bg-[#44843c]/10 text-[#44843c] text-xs rounded font-medium">✓ Licencié</span>
                                                <span x-show="selectedUser && !selectedUser.hasLicense && selectedUser.pps" class="px-2 py-1 bg-[#44843c]/10 text-[#44843c] text-xs rounded">PPS fourni</span>
                                                <span x-show="selectedUser && !selectedUser.hasLicense && !selectedUser.pps" class="px-2 py-1 bg-yellow-100 text-yellow-700 text-xs rounded">PPS à fournir</span>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button"
                                            @click="clearSelection()"
                                            class="flex-shrink-0 p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- PPS (si non licencié) -->
                        <template x-if="selectedUser && selectedUser.hasLicense === false">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        Numéro PPS (optionnel)
                                    </span>
                                </label>
                                <input type="text"
                                       name="pps"
                                       x-model="pps"
                                       placeholder="PABC123EFG4"
                                       pattern="^P[A-Z]{3}\d{3}[A-Z]{3}\d$"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] focus:outline-none">
                                <p class="text-xs text-gray-500 mt-1">Le membre pourra ajouter son PPS plus tard si nécessaire</p>
                            </div>
                        </template>

                        <!-- Bouton d'ajout -->
                        <div>
                            <button type="submit"
                                    :disabled="!selectedUser"
                                    class="w-full px-6 py-3 bg-[#44843c] text-white rounded-lg hover:bg-[#2d5a27] font-semibold transition disabled:bg-gray-300 disabled:cursor-not-allowed cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#44843c] focus:ring-offset-2"
                                    x-text="selectedUser ? 'Ajouter ce membre à l\'équipe' : 'Sélectionnez d\'abord un participant'">
                            </button>
                        </div>
                    </form>

                    @error('user_id')
                        <div class="mx-4 sm:mx-6 mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-red-700 text-sm">{{ $message }}</p>
                        </div>
                    @enderror
                    @error('pps')
                        <div class="mx-4 sm:mx-6 mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-red-700 text-sm">{{ $message }}</p>
                        </div>
                    @enderror
                    </div>
                @else
                    <!-- Placeholder pour non-responsable -->
                    <div></div>
                @endif

                <!-- Colonne droite : Participants -->
                <div class="bg-white shadow-md rounded-lg border border-gray-200">
                    <div class="bg-gray-100 px-4 sm:px-6 py-3 sm:py-4 rounded-t-lg border-b border-gray-200">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-gray-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <h2 class="text-lg sm:text-xl font-semibold text-gray-900">
                                Membres de l'équipe
                            </h2>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 mt-1">
                            <span class="px-2.5 sm:px-3 py-1 bg-[#44843c]/10 text-[#44843c] rounded-full text-xs sm:text-sm font-medium whitespace-nowrap">
                                {{ $team->participants->count() }} / {{ $team->race->race_max_participant ?? '∞' }}
                            </span>
                            @if($team->race->race_min_participant)
                                @if($team->isInvalid())
                                    <span class="px-2.5 sm:px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs sm:text-sm font-medium whitespace-nowrap">
                                        ✗ Invalide
                                    </span>
                                @elseif($team->isComplete())
                                    <span class="px-2.5 sm:px-3 py-1 bg-[#44843c]/10 text-[#44843c] rounded-full text-xs sm:text-sm font-medium whitespace-nowrap">
                                        ✓ Complète
                                    </span>
                                @else
                                    <span class="px-2.5 sm:px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs sm:text-sm font-medium whitespace-nowrap">
                                        Min: {{ $team->race->race_min_participant }}
                                    </span>
                                @endif
                            @endif
                        </div>
                    </div>

                    @if($team->participants->count() > 0)
                        <div class="p-4 sm:p-6 space-y-3 max-h-[400px] sm:max-h-[600px] overflow-y-auto">
                            @foreach($team->participants as $participant)
                                <div class="bg-gray-50 border border-gray-200 px-3 sm:px-4 py-3 rounded-lg hover:border-[#44843c] transition">
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 sm:gap-4 mb-2">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-1">
                                                <span class="font-medium text-sm sm:text-base text-gray-900 break-words">
                                                    {{ $participant->user_firstname }} {{ $participant->user_name }}
                                                </span>
                                                @if($participant->user_id === $team->user_id)
                                                    <span class="px-2 py-0.5 sm:py-1 bg-[#44843c]/10 text-[#44843c] text-xs rounded font-medium whitespace-nowrap">Responsable</span>
                                                @endif
                                                @if($participant->hasLicence())
                                                    <span class="px-2 py-0.5 sm:py-1 bg-[#44843c]/10 text-[#44843c] text-xs rounded font-medium whitespace-nowrap">Licencié</span>
                                                @endif
                                            </div>
                                            <div class="text-xs sm:text-sm text-gray-600 break-all">{{ $participant->user_email }}</div>
                                        </div>
                                        <div class="flex items-center gap-2 flex-shrink-0">
                                            @if(!$participant->hasLicence())
                                                @if($participant->user_medical_doc_path)
                                                    <span class="px-2.5 sm:px-3 py-1 bg-[#44843c]/10 text-[#44843c] text-xs sm:text-sm rounded-full flex items-center gap-1 font-medium whitespace-nowrap">
                                                        <svg class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        <span class="hidden sm:inline">PPS OK</span>
                                                        <span class="sm:hidden">✓</span>
                                                    </span>
                                                @else
                                                    <span class="px-2.5 sm:px-3 py-1 bg-red-100 text-red-700 text-xs sm:text-sm rounded-full flex items-center gap-1 font-medium whitespace-nowrap">
                                                        <svg class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                        <span class="hidden sm:inline">PPS manquant</span>
                                                        <span class="sm:hidden">✗</span>
                                                    </span>
                                                @endif
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Formulaire PPS pour le responsable --}}
                                    @if(auth()->id() === $team->user_id && !$participant->hasLicence())
                                        <div class="mt-3 pt-3 border-t border-gray-200">
                                            <form action="{{ route('teams.update-member-pps', ['teamId' => $team->team_id, 'userId' => $participant->user_id]) }}" method="POST" class="flex flex-col sm:flex-row gap-2">
                                                @csrf
                                                <div class="flex-1">
                                                    <input type="text"
                                                           name="pps"
                                                           value="{{ $participant->user_medical_doc_path }}"
                                                           placeholder="PABC123EFG4"
                                                           pattern="^P[A-Z]{3}\d{3}[A-Z]{3}\d$"
                                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] text-sm"
                                                           required>
                                                    <p class="text-xs text-gray-500 mt-1">En tant que responsable, vous pouvez {{ $participant->user_medical_doc_path ? 'modifier' : 'ajouter' }} le PPS de ce membre</p>
                                                </div>
                                                <button type="submit" class="px-4 py-2 bg-[#44843c] text-white rounded-lg hover:bg-[#2d5a27] text-sm font-medium whitespace-nowrap self-start sm:self-auto">
                                                    {{ $participant->user_medical_doc_path ? 'Mettre à jour' : 'Ajouter PPS' }}
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12 p-6">
                            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <p class="text-gray-600 font-medium mb-1">Aucun membre dans cette équipe</p>
                            <p class="text-sm text-gray-500">Ajoutez des participants pour compléter votre équipe</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Gestion des liaisons Majeur-Mineur -->
            @if(auth()->id() === $team->user_id && count($minorsNeedingResponsible) > 0)
                <div class="bg-white shadow-md rounded-lg border border-gray-200 mb-6">
                    <div class="bg-[#FF9800] text-white px-4 sm:px-6 py-3 sm:py-4 rounded-t-lg">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <h2 class="text-lg sm:text-xl font-semibold">Liaison Majeur-Mineur</h2>
                        </div>
                        <p class="text-xs sm:text-sm text-orange-100 mt-1">
                            Certains participants mineurs doivent être liés à un majeur de l'équipe
                        </p>
                    </div>

                    <div class="p-4 sm:p-6">
                        @if(count($availableMajors) === 0)
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <div class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div class="flex-1">
                                        <p class="font-semibold text-red-800 mb-1">Aucun majeur dans l'équipe</p>
                                        <p class="text-sm text-red-700">
                                            Vous devez ajouter au moins un participant majeur (18 ans ou plus) à l'équipe pour pouvoir lier les mineurs.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <form action="{{ route('teams.update-responsibles', $team->team_id) }}" method="POST" class="space-y-4">
                                @csrf

                                <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-4">
                                    <p class="text-sm text-orange-900">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <strong>Règles d'âge pour cette course :</strong>
                                    </p>
                                    <ul class="text-sm text-orange-800 mt-2 ml-5 space-y-1 list-disc">
                                        @if($team->race->race_limit_age)
                                            <li>
                                                <strong>Moins de {{ $team->race->race_limit_age }} ans :</strong>
                                                Doit avoir un majeur (18+) responsable lié
                                            </li>
                                        @endif
                                        @if($team->race->race_limit_age && $team->race->race_major_age)
                                            <li>
                                                <strong>{{ $team->race->race_limit_age }}-{{ $team->race->race_major_age }} ans :</strong>
                                                Doit avoir un majeur responsable OU être licencié
                                            </li>
                                        @endif
                                        @if($team->race->race_major_age)
                                            <li>
                                                <strong>{{ $team->race->race_major_age }} ans et + :</strong>
                                                Participation libre, pas de responsable requis
                                            </li>
                                        @endif
                                    </ul>
                                </div>

                                @foreach($minorsNeedingResponsible as $minor)
                                    @php
                                        $minorAge = \Carbon\Carbon::parse($minor->user_birth_date)->diffInYears($team->race->race_start);
                                    @endphp
                                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-3">
                                            <div class="flex-1">
                                                <p class="font-semibold text-gray-900">
                                                    {{ $minor->user_firstname }} {{ $minor->user_name }}
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    {{ $minorAge }} ans le jour de la course
                                                    @if(!$minor->hasLicence())
                                                        <span class="text-orange-600 font-medium"> - Non licencié</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Majeur responsable <span class="text-red-500">*</span>
                                            </label>
                                            <select name="responsibles[{{ $minor->user_id }}]"
                                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843C] focus:border-[#44843C]"
                                                    required>
                                                <option value="">-- Sélectionnez un majeur --</option>
                                                @foreach($availableMajors as $major)
                                                    @php
                                                        $majorAge = \Carbon\Carbon::parse($major->user_birth_date)->diffInYears($team->race->race_start);
                                                    @endphp
                                                    <option value="{{ $major->user_id }}"
                                                            @if(isset($currentResponsibles[$minor->user_id]) && $currentResponsibles[$minor->user_id] === $major->user_id) selected @endif>
                                                        {{ $major->user_firstname }} {{ $major->user_name }} ({{ $majorAge }} ans)
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="flex gap-3 pt-2">
                                    <button type="submit"
                                            class="flex-1 px-6 py-3 bg-[#44843C] text-white rounded-lg hover:bg-[#2D5C28] font-semibold transition">
                                        Enregistrer les liaisons
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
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
                                        En tant que responsable, vous pouvez contacter vos coéquipiers pour leur rappeler d'ajouter leur PPS.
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

            <!-- Actions -->
            <div class="mt-4 sm:mt-6 flex flex-col sm:flex-row gap-3 sm:gap-4">
                <a href="{{ route('teams.index') }}" class="w-full sm:w-auto px-6 py-3 bg-[#44843c] text-white rounded-lg hover:bg-[#2d5a27] font-medium transition inline-flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Mes équipes
                </a>
                <a href="{{ route('home') }}" class="w-full sm:w-auto px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition text-center">
                    Retour à l'accueil
                </a>
            </div>
        </div>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
