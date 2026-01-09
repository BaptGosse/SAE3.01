@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto">
            
            <div class="bg-white shadow-md rounded-lg p-6 mb-6 border border-gray-200">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Créer une équipe</h1>
                
                {{-- Display basic Raid/Race info --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                    <div>
                        <span class="font-semibold text-gray-700">Raid:</span>
                        <p class="text-gray-900">{{ $race->raid->raid_name }}</p>
                    </div>
                    <div>
                        <span class="font-semibold text-gray-700">Course:</span>
                        <p class="text-gray-900">{{ $race->race_name }}</p>
                    </div>
                    <div>
                        <span class="font-semibold text-gray-700">Date:</span>
                        <p class="text-gray-900">{{ $race->race_start->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                {{-- Pricing & Payment Information (if applicable) --}}
                <div class="mt-4 pt-4 border-t border-gray-200 space-y-3">
                    @if($race->race_licprice)
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-sm text-gray-600">
                                <span class="font-semibold text-gray-700">Prix de l'inscription:</span>
                                <span class="text-gray-900">{{ number_format($race->race_licprice, 2) }}€</span>
                            </span>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                            <p class="text-xs text-blue-700">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Le paiement sera à effectuer <strong>le jour de la course</strong> par le responsable d'équipe auprès des organisateurs.
                            </p>
                        </div>
                    @endif

                    {{-- Capacity Check: Show registration progress --}}
                    @if($race->race_max_team)
                        <p class="text-sm text-gray-600">
                            <span class="font-semibold text-gray-700">Équipes inscrites:</span>
                            <span class="text-gray-900">{{ $teamsCount }} / {{ $race->race_max_team }}</span>
                            @if($maxTeamsReached)
                                <span class="ml-2 px-2 py-1 bg-red-100 text-red-700 text-xs rounded">Complet</span>
                            @elseif($teamsCount >= $race->race_max_team * 0.8)
                                <span class="ml-2 px-2 py-1 bg-yellow-100 text-yellow-700 text-xs rounded">Bientôt complet</span>
                            @endif
                        </p>
                    @endif
                </div>
            </div>

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-400 p-6 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Erreur</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <p>{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-400 p-6 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-green-800">Succès</h3>
                            <div class="mt-2 text-sm text-green-700">
                                <p>{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Laravel Validation Errors --}}
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-400 p-6 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Erreurs de validation</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Block form if max teams reached --}}
            @if($maxTeamsReached)
                <div class="bg-red-50 border-l-4 border-red-400 p-6 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Inscriptions fermées</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <p>Le nombre maximal d'équipes ({{ $race->race_max_team }}) pour cette course est atteint.</p>
                                <p class="mt-2">Il n'est plus possible de créer une nouvelle équipe pour cette course.</p>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    Retour à l'accueil
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(!$maxTeamsReached)
            <div class="bg-white shadow-md rounded-lg p-8 border border-gray-200"
                 x-data="teamForm()"
                 x-init="init()">

                <form method="POST" action="{{ route('teams.store') }}" id="createTeamForm" onsubmit="console.log('Form submitting...'); return true;">

                    @csrf
                    <input type="hidden" name="race_id" value="{{ $race->race_id }}">

                    <div class="mb-8">
                        <label for="team_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nom de l'équipe <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="team_name"
                               name="team_name"
                               required
                               maxlength="32"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] focus:outline-none"
                               placeholder="Ex: Les Conquérants">
                        @error('team_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8">
                        <h2 class="text-xl font-semibold text-gray-900 mb-2">Membres de l'équipe</h2>

                        <p class="text-sm text-gray-600 mb-4">
                            En tant que responsable, vous pouvez ajouter des coéquipiers. Si vous souhaitez également participer à la course, ajoutez-vous dans la liste des participants.
                            @if($race->race_max_participant_team)
                                <br><strong>Maximum :</strong> {{ $race->race_max_participant_team }} participants par équipe.
                            @endif

                        </p>

                        {{-- License Warning: Display if chip or special allocation is enabled --}}
                        @if($race->race_puce == 1 || $race->race_id_vik_allocate == 1)
                            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-yellow-800">Licence obligatoire</h3>
                                        <div class="mt-2 text-sm text-yellow-700">
                                            @if($race->race_puce == 1)
                                                <p>Cette course nécessite une puce électronique. Seuls les membres licenciés peuvent y participer.</p>
                                            @else
                                                <p>Cette course est une compétition. Seuls les membres licenciés peuvent y participer.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="relative mb-6">
                            <label for="search_member" class="block text-sm font-medium text-gray-700 mb-2">
                                Rechercher un membre
                            </label>
                            <input type="text"
                                   id="search_member"
                                   x-model="searchQuery"
                                   @input.debounce.300ms="searchUsers"
                                   @focus="showResults = true"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] focus:outline-none"
                                   placeholder="Tapez un nom, prénom ou email...">

                            <div x-show="showResults && searchResults.length > 0"
                                 @click.away="showResults = false"
                                 class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                <template x-for="user in searchResults" :key="user.id">
                                    <div @click="addParticipant(user)"
                                         {{-- Conditional styling for disabled/ineligible users --}}
                                         :class="user.hasScheduleConflict || user.isAlreadyParticipant || user.notEligible ? 'bg-red-50 border-red-200 cursor-not-allowed opacity-75' : 'hover:bg-[#e8f5e8] cursor-pointer'"
                                         class="px-4 py-3 border-b border-gray-200 last:border-0">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1">
                                                <div class="font-medium text-gray-900" x-text="user.name"></div>
                                                <div class="text-sm text-gray-600" x-text="user.email"></div>
                                            </div>

                                            <div x-show="user.hasScheduleConflict || user.isAlreadyParticipant || user.notEligible" class="ml-2">
                                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            </div>
                                        </div>
                                        {{-- Various Error Messages for ineligible users --}}
                                        <div x-show="user.isAlreadyParticipant" class="mt-2 text-xs text-red-700 flex items-start gap-1">
                                            <svg class="w-3 h-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            <span>Déjà participant à cette course</span>
                                        </div>
                                        <div x-show="user.notEligible && !user.isAlreadyParticipant" class="mt-2 text-xs text-red-700 flex items-start gap-1">
                                            <svg class="w-3 h-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            <span x-text="user.notEligibleReason"></span>
                                        </div>
                                        <div x-show="user.hasScheduleConflict && !user.isAlreadyParticipant && !user.notEligible" class="mt-2 text-xs text-red-700 flex items-start gap-1">
                                            <svg class="w-3 h-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            <span>Conflit d'horaires</span>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div x-show="showResults && searchQuery.length >= 2 && searchResults.length === 0 && !searching"
                                 @click.away="showResults = false"
                                 class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg p-4">
                                <p class="text-gray-600 mb-3">Aucun utilisateur trouvé.</p>
                                <button type="button"
                                        @click="showInviteForm = true; showResults = false"
                                        class="text-[#44843c] hover:text-[#2d5a27] font-medium text-sm cursor-pointer focus:outline-none focus:underline">
                                    Inviter cette personne par email →
                                </button>
                            </div>
                        </div>

                        <div x-show="showInviteForm" class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                            <h3 class="font-medium text-gray-900 mb-4">Inviter une personne non inscrite</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Prénom <span class="text-red-500">*</span></label>
                                    <input type="text"
                                           x-model="inviteForm.firstname"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom <span class="text-red-500">*</span></label>
                                    <input type="text"
                                           x-model="inviteForm.name"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                                    <input type="email"
                                           x-model="inviteForm.email"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] focus:outline-none">
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <button type="button"
                                        @click="addInvitation"
                                        class="px-4 py-2 bg-[#44843c] text-white rounded-lg hover:bg-[#2d5a27] font-medium cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#44843c] focus:ring-offset-2">
                                    Ajouter l'invitation
                                </button>
                                <button type="button"
                                        @click="showInviteForm = false; resetInviteForm()"
                                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-medium cursor-pointer focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2">
                                    Annuler
                                </button>
                            </div>
                        </div>

                        <div x-show="invitations.length > 0" class="space-y-3 mb-6">
                            <h3 class="text-sm font-medium text-gray-700">Invitations en attente:</h3>
                            <template x-for="(invitation, index) in invitations" :key="index">
                                <div class="flex items-center justify-between bg-blue-50 border border-blue-200 px-4 py-3 rounded-lg">
                                    <div>
                                        <div class="font-medium text-gray-900">
                                            <span x-text="invitation.firstname"></span> <span x-text="invitation.name"></span>
                                        </div>
                                        <div class="text-sm text-gray-600" x-text="invitation.email"></div>
                                    </div>
                                    <button type="button"
                                            @click="removeInvitation(index)"
                                            class="text-red-600 hover:text-red-800 cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500 rounded">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    {{-- Hidden inputs to send invitations array to backend --}}
                                    <input type="hidden" :name="'invitations[' + index + '][firstname]'" :value="invitation.firstname">
                                    <input type="hidden" :name="'invitations[' + index + '][name]'" :value="invitation.name">
                                    <input type="hidden" :name="'invitations[' + index + '][email]'" :value="invitation.email">
                                </div>
                            </template>
                        </div>

                        <div class="space-y-3 mb-6">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-medium text-gray-700">Participants sélectionnés:</h3>
                                <div x-show="maxParticipants" class="text-sm font-medium" :class="participants.length >= maxParticipants ? 'text-orange-600' : 'text-gray-600'">
                                    <span x-text="participants.length"></span> / <span x-text="maxParticipants"></span>
                                </div>
                            </div>
                            <div x-show="maxParticipants && participants.length >= maxParticipants" class="bg-orange-50 border border-orange-200 text-orange-700 px-4 py-2 rounded-lg text-sm">
                                ⚠️ Nombre maximum de participants atteint
                            </div>
                            <div x-show="participants.length === 0" class="text-sm text-gray-500 bg-gray-50 p-4 rounded-lg border border-gray-200">
                                Aucun participant ajouté pour le moment.
                            </div>
                            <template x-for="(participant, index) in participants" :key="participant.id">
                                <div class="bg-green-50 border border-green-200 px-4 py-3 rounded-lg">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-900" x-text="participant.name"></div>
                                            <div class="text-sm text-gray-600" x-text="participant.email"></div>
                                            <div class="text-xs text-gray-500 mt-1" x-show="participant.hasLicense">
                                                ✓ Licencié
                                            </div>
                                        </div>
                                        <button type="button"
                                                @click="removeParticipant(participant.id)"
                                                class="text-red-600 hover:text-red-800 cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500 rounded">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>

                                    <div x-show="!participant.hasLicense" class="mt-3 pt-3 border-t border-green-300">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Numéro PPS (certificat médical)
                                            <span class="text-xs font-normal text-gray-500">(Format: PABC123EFG4)</span>
                                        </label>
                                        <input type="text"
                                               x-model="participant.pps"
                                               placeholder="PABC123EFG4"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] focus:outline-none text-sm">

                                        <p class="text-xs text-gray-500 mt-1">
                                            Si le participant a déjà un PPS enregistré, il sera pré-rempli.
                                        </p>
                                        <p class="text-xs text-yellow-700 mt-1 flex items-center gap-1" x-show="!participant.pps || participant.pps.length === 0">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            Le PPS peut être ajouté maintenant ou plus tard, mais sera obligatoire avant la course.
                                        </p>
                                    </div>

                                    {{-- Hidden inputs to send participants array to backend --}}
                                    <input type="hidden" name="participants[]" :value="participant.id">
                                    <template x-if="!participant.hasLicense">
                                        <input type="hidden" :name="'pps[' + participant.id + ']'" :value="participant.pps || ''">
                                    </template>

                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit"
                                onclick="console.log('Button clicked!'); return true;"
                                class="flex-1 bg-[#44843c] text-white py-3 px-6 rounded-lg hover:bg-[#2d5a27] font-medium transition focus:outline-none focus:ring-2 focus:ring-[#44843c] focus:ring-offset-2">
                            Créer l'équipe
                        </button>
                        <a href="{{ route('raid.show', $race->raid_id) }}"
                           class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition text-center">

                            Annuler
                        </a>
                    </div>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
function teamForm() {
    return {
        // Alpine.js Reactive Data
        searchQuery: '',
        searchResults: [],
        showResults: false,
        searching: false,
        participants: [],
        invitations: [],
        showInviteForm: false,
        inviteForm: {
            firstname: '',
            name: '',
            email: ''
        },
        raceId: {{ $race->race_id }},
        maxParticipants: {{ $race->race_max_participant_team ?? 'null' }},

        init() {
            // Initialization hook
        },

        // API User Search
        async searchUsers() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }

            this.searching = true;
            try {
                const response = await fetch(`/api/teams/search-users?q=${encodeURIComponent(this.searchQuery)}&race_id=${this.raceId}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                this.searchResults = await response.json();
                this.showResults = true;
            } catch (error) {
                console.error('Erreur de recherche:', error);
            } finally {
                this.searching = false;
            }
        },

        // Add user to the participant list (with validation)
        addParticipant(user) {
            // Check if already in current list
            if (this.participants.find(p => p.id === user.id)) {
                alert('Ce participant est déjà dans la liste.');
                return;
            }

            // Check max participants limit
            if (this.maxParticipants && this.participants.length >= this.maxParticipants) {
                alert(`❌ Impossible d'ajouter ${user.name}.\n\nLe nombre maximum de participants (${this.maxParticipants}) pour cette équipe est atteint.`);
                return;
            }
            
            // Check if user is already registered elsewhere for this race
            if (user.isAlreadyParticipant) {
                alert(`❌ Impossible d'ajouter ${user.name}.\n\nCette personne est déjà inscrite en tant que participant à cette course.\nElle ne peut pas rejoindre une autre équipe.`);
                return;
            }

            // Check eligibility (License rules)
            if (user.notEligible) {
                alert(`❌ Impossible d'ajouter ${user.name}.\n\n${user.notEligibleReason}.\nSeuls les membres licenciés peuvent participer à cette course.`);
                return;
            }
            
            // Check schedule conflicts
            if (user.hasScheduleConflict) {
                const conflictDetails = user.conflictingRaces.map(r => `${r.name} (${r.start} - ${r.end})`).join(', ');
                alert(`❌ Impossible d'ajouter ${user.name}.\n\nCette personne a un conflit d'horaires avec : ${conflictDetails}`);
                return;
            }

            // Add user to list, preserving any existing PPS data
            this.participants.push({
                ...user,
                pps: user.pps || '' 
            });
            this.searchQuery = '';
            this.searchResults = [];
            this.showResults = false;
        },

        removeParticipant(userId) {
            this.participants = this.participants.filter(p => p.id !== userId);
        },

        // Add external invitation
        addInvitation() {
            if (!this.inviteForm.firstname || !this.inviteForm.name || !this.inviteForm.email) {
                alert('Veuillez remplir tous les champs de l\'invitation.');
                return;
            }

            this.invitations.push({ ...this.inviteForm });
            this.resetInviteForm();
            this.showInviteForm = false;
        },

        removeInvitation(index) {
            this.invitations.splice(index, 1);
        },

        resetInviteForm() {
            this.inviteForm = {
                firstname: '',
                name: '',
                email: ''
            };
        }
    };
}
</script>
@endsection