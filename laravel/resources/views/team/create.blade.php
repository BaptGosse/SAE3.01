<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Créer une équipe - {{ $race->race_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900">
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Créer une équipe</h1>
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    <p><strong>Raid:</strong> {{ $race->raid->raid_name }}</p>
                    <p><strong>Course:</strong> {{ $race->race_name }} - {{ $race->raceType->race_label }}</p>
                    <p><strong>Date:</strong> {{ $race->race_start->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6"
                 x-data="teamForm()"
                 x-init="init()">
                <form method="POST" action="{{ route('teams.store') }}" @submit="submitForm">
                    @csrf
                    <input type="hidden" name="race_id" value="{{ $race->race_id }}">

                    <!-- Team Name -->
                    <div class="mb-6">
                        <label for="team_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Nom de l'équipe *
                        </label>
                        <input type="text"
                               id="team_name"
                               name="team_name"
                               required
                               maxlength="32"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                               placeholder="Ex: Les Vikings">
                        @error('team_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Participants Section -->
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Membres de l'équipe</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                            En tant que créateur, vous êtes automatiquement capitaine de l'équipe. Ajoutez vos coéquipiers ci-dessous.
                        </p>

                        <!-- Search Input -->
                        <div class="relative mb-4">
                            <label for="search_member" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Rechercher un membre
                            </label>
                            <input type="text"
                                   id="search_member"
                                   x-model="searchQuery"
                                   @input.debounce.300ms="searchUsers"
                                   @focus="showResults = true"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                                   placeholder="Tapez un nom, prénom ou email...">

                            <!-- Search Results Dropdown -->
                            <div x-show="showResults && searchResults.length > 0"
                                 @click.away="showResults = false"
                                 class="absolute z-10 w-full mt-1 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                <template x-for="user in searchResults" :key="user.id">
                                    <div @click="addParticipant(user)"
                                         class="px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer border-b border-gray-200 dark:border-gray-700 last:border-0">
                                        <div class="font-medium text-gray-900 dark:text-white" x-text="user.name"></div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400" x-text="user.email"></div>
                                    </div>
                                </template>
                            </div>

                            <!-- No Results Message -->
                            <div x-show="showResults && searchQuery.length >= 2 && searchResults.length === 0 && !searching"
                                 @click.away="showResults = false"
                                 class="absolute z-10 w-full mt-1 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-lg p-4">
                                <p class="text-gray-600 dark:text-gray-400 mb-3">Aucun utilisateur trouvé.</p>
                                <button type="button"
                                        @click="showInviteForm = true; showResults = false"
                                        class="text-blue-600 dark:text-blue-400 hover:underline text-sm">
                                    Inviter cette personne par email
                                </button>
                            </div>
                        </div>

                        <!-- Selected Participants -->
                        <div class="space-y-2 mb-4">
                            <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300">Participants sélectionnés:</h3>
                            <div x-show="participants.length === 0" class="text-sm text-gray-500 dark:text-gray-400">
                                Aucun participant ajouté pour le moment.
                            </div>
                            <template x-for="participant in participants" :key="participant.id">
                                <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-700 px-4 py-2 rounded-lg">
                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-white" x-text="participant.name"></div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400" x-text="participant.email"></div>
                                    </div>
                                    <button type="button"
                                            @click="removeParticipant(participant.id)"
                                            class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    <input type="hidden" name="participants[]" :value="participant.id">
                                </div>
                            </template>
                        </div>

                        <!-- Invite Form -->
                        <div x-show="showInviteForm" class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-4">
                            <h3 class="font-medium text-gray-900 dark:text-white mb-3">Inviter une personne non inscrite</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                                <div>
                                    <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1">Prénom *</label>
                                    <input type="text"
                                           x-model="inviteForm.firstname"
                                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1">Nom *</label>
                                    <input type="text"
                                           x-model="inviteForm.name"
                                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1">Email *</label>
                                    <input type="email"
                                           x-model="inviteForm.email"
                                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm">
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button type="button"
                                        @click="addInvitation"
                                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                                    Ajouter l'invitation
                                </button>
                                <button type="button"
                                        @click="showInviteForm = false; resetInviteForm()"
                                        class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500 text-sm">
                                    Annuler
                                </button>
                            </div>
                        </div>

                        <!-- Pending Invitations -->
                        <div x-show="invitations.length > 0" class="space-y-2">
                            <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300">Invitations en attente:</h3>
                            <template x-for="(invitation, index) in invitations" :key="index">
                                <div class="flex items-center justify-between bg-yellow-50 dark:bg-yellow-900/20 px-4 py-2 rounded-lg border border-yellow-200 dark:border-yellow-800">
                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-white" x-text="invitation.firstname + ' ' + invitation.name"></div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400" x-text="invitation.email"></div>
                                        <div class="text-xs text-yellow-700 dark:text-yellow-500">En attente d'inscription</div>
                                    </div>
                                    <button type="button"
                                            @click="removeInvitation(index)"
                                            class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    <input type="hidden" :name="'invitations['+index+'][firstname]'" :value="invitation.firstname">
                                    <input type="hidden" :name="'invitations['+index+'][name]'" :value="invitation.name">
                                    <input type="hidden" :name="'invitations['+index+'][email]'" :value="invitation.email">
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-4">
                        <button type="submit"
                                class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                            Créer l'équipe
                        </button>
                        <a href="{{ url()->previous() }}"
                           class="px-6 py-3 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500 font-medium">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function teamForm() {
            return {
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

                init() {
                    // Initialize
                },

                async searchUsers() {
                    if (this.searchQuery.length < 2) {
                        this.searchResults = [];
                        return;
                    }

                    this.searching = true;
                    try {
                        const response = await fetch(`/api/teams/search-users?q=${encodeURIComponent(this.searchQuery)}`, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });
                        this.searchResults = await response.json();
                        this.showResults = true;
                    } catch (error) {
                        console.error('Search error:', error);
                    } finally {
                        this.searching = false;
                    }
                },

                addParticipant(user) {
                    if (!this.participants.find(p => p.id === user.id)) {
                        this.participants.push(user);
                    }
                    this.searchQuery = '';
                    this.searchResults = [];
                    this.showResults = false;
                },

                removeParticipant(userId) {
                    this.participants = this.participants.filter(p => p.id !== userId);
                },

                addInvitation() {
                    if (this.inviteForm.firstname && this.inviteForm.name && this.inviteForm.email) {
                        this.invitations.push({...this.inviteForm});
                        this.resetInviteForm();
                        this.showInviteForm = false;
                    }
                },

                removeInvitation(index) {
                    this.invitations.splice(index, 1);
                },

                resetInviteForm() {
                    this.inviteForm = { firstname: '', name: '', email: '' };
                },

                submitForm(e) {
                    // Form will submit normally with the hidden inputs
                }
            }
        }
    </script>
</body>
</html>
