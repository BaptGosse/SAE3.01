@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8 max-w-4xl">
    
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Créer un nouveau raid</h1>
        <p class="text-gray-600 mt-1">Remplissez les informations pour créer votre raid</p>
    </div>

    {{-- 
        Creation Form
        - Points to the 'store' route.
        - Requires 'multipart/form-data' because of the image upload field.
    --}}
    <form action="{{ route('raids.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-md p-8">
        @csrf

        {{-- General Information Section --}}
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 pb-2 border-b">Informations générales</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Raid Name Input --}}
                <div class="md:col-span-2">
                    <label for="raid_name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom du raid <span class="text-red-500">*</span>
                    </label>
                    {{-- Uses old() to repopulate field if server-side validation fails --}}
                    <input type="text" 
                           id="raid_name" 
                           name="raid_name" 
                           value="{{ old('raid_name') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_name') border-red-500 @enderror"
                           maxlength="32"
                           required>
                    @error('raid_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 
                    Organizer Selection (AJAX Powered)
                    This UI component allows searching for an existing user.
                    The actual data sent to the backend is the hidden 'organizer_id'.
                --}}
                <div class="md:col-span-2">
                    <label for="organizer_search" class="block text-sm font-medium text-gray-700 mb-2">
                        Responsable du raid <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="organizer_search" 
                           placeholder="Rechercher un utilisateur..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    
                    {{-- Hidden input storing the selected user ID --}}
                    <input type="hidden" id="organizer_id" name="organizer_id" value="{{ old('organizer_id') }}">
                    
                    {{-- Container for search results (populated via JS) --}}
                    <div id="organizer_results" class="mt-2 border border-gray-200 rounded-lg hidden max-h-48 overflow-y-auto"></div>
                    
                    {{-- Container for the selected user badge --}}
                    <div id="selected_organizer" class="mt-2"></div>
                    
                    {{-- 
                        Fallback: Email Invitation
                        If the AJAX search returns no results, this section becomes visible (via JS)
                        allowing the admin to invite an external person by email.
                    --}}
                    <div id="email_invitation" class="mt-4 hidden">
                        <p class="text-sm text-gray-600 mb-3">Personne non trouvée ? Invitez-la par email :</p>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input type="text" 
                                   name="organizer_firstname" 
                                   placeholder="Prénom"
                                   value="{{ old('organizer_firstname') }}"
                                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            <input type="text" 
                                   name="organizer_lastname" 
                                   placeholder="Nom"
                                   value="{{ old('organizer_lastname') }}"
                                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                            <input type="email" 
                                   name="organizer_email" 
                                   placeholder="Email"
                                   value="{{ old('organizer_email') }}"
                                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                    @error('organizer_email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Location Input --}}
                <div class="md:col-span-2">
                    <label for="raid_address" class="block text-sm font-medium text-gray-700 mb-2">
                        Lieu du raid
                    </label>
                    <input type="text" 
                           id="raid_address" 
                           name="raid_address" 
                           value="{{ old('raid_address') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_address') border-red-500 @enderror"
                           maxlength="64">
                    @error('raid_address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Dates Configuration --}}
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 pb-2 border-b">Dates</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Registration Start Date --}}
                <div>
                    <label for="raid_start_insc" class="block text-sm font-medium text-gray-700 mb-2">
                        Début des inscriptions <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="raid_start_insc" 
                           name="raid_start_insc" 
                           value="{{ old('raid_start_insc') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_start_insc') border-red-500 @enderror"
                           required>
                    @error('raid_start_insc')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Registration End Date --}}
                <div>
                    <label for="raid_end_insc" class="block text-sm font-medium text-gray-700 mb-2">
                        Fin des inscriptions <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="raid_end_insc" 
                           name="raid_end_insc" 
                           value="{{ old('raid_end_insc') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_end_insc') border-red-500 @enderror"
                           required>
                    @error('raid_end_insc')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Event Start Date --}}
                <div>
                    <label for="raid_start" class="block text-sm font-medium text-gray-700 mb-2">
                        Début du raid <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="raid_start" 
                           name="raid_start" 
                           value="{{ old('raid_start') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_start') border-red-500 @enderror"
                           required>
                    @error('raid_start')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Event End Date --}}
                <div>
                    <label for="raid_end" class="block text-sm font-medium text-gray-700 mb-2">
                        Fin du raid <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="raid_end" 
                           name="raid_end" 
                           value="{{ old('raid_end') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_end') border-red-500 @enderror"
                           required>
                    @error('raid_end')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Contact & Additional Info --}}
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 pb-2 border-b">Contact et informations</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- 
                    Read-only fields: 
                    These values are injected from the Club model associated with the current user.
                    They are informational only and cannot be edited in this form.
                --}}
                <div class="md:col-span-2">
                    <label for="club_contact_info" class="block text-sm font-medium text-gray-700 mb-2">
                        Contact (informations du club)
                    </label>
                    <input type="text"
                           id="club_contact_info"
                           value="{{ $club->club_contact_info ?? 'Non renseigné' }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed"
                           readonly>
                    <p class="text-gray-500 text-xs mt-1">
                        Ces informations proviennent du club et peuvent être modifiées dans la gestion du club.
                    </p>
                </div>

                <div class="md:col-span-2">
                    <label for="club_website" class="block text-sm font-medium text-gray-700 mb-2">
                        Site web (informations du club)
                    </label>
                    <input type="text"
                           id="club_website"
                           value="{{ $club->club_website ?? 'Non renseigné' }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed"
                           readonly>
                    <p class="text-gray-500 text-xs mt-1">
                        Ces informations proviennent du club et peuvent être modifiées dans la gestion du club.
                    </p>
                </div>

                {{-- Image Upload --}}
                <div class="md:col-span-2">
                    <label for="raid_image" class="block text-sm font-medium text-gray-700 mb-2">
                        Illustration du raid
                    </label>
                    <input type="file" 
                           id="raid_image" 
                           name="raid_image" 
                           accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_image') border-red-500 @enderror">
                    <p class="text-gray-500 text-xs mt-1">Formats acceptés : JPEG, JPG, PNG, GIF, WEBP (max 2 Mo)</p>
                    @error('raid_image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex justify-between items-center pt-6 border-t">
            <a href="{{ route('raids.index') }}" 
               class="text-gray-600 hover:text-gray-900 transition">
                ← Annuler
            </a>
            <button type="submit" 
                    class="bg-green-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-green-700 transition">
                Créer le raid
            </button>
        </div>
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const searchInput = document.getElementById('organizer_search');
    const resultsDiv = document.getElementById('organizer_results');
    const selectedDiv = document.getElementById('selected_organizer');
    const organizerIdInput = document.getElementById('organizer_id');
    const emailInvitationDiv = document.getElementById('email_invitation');
    let searchTimeout;

    // Search input listener with debouncing
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout); // Reset debounce timer
        const query = this.value.trim();

        // Minimum 2 characters required to trigger search
        if (query.length < 2) {
            resultsDiv.classList.add('hidden');
            emailInvitationDiv.classList.add('hidden');
            return;
        }

        // Wait 300ms after typing stops before calling API
        searchTimeout = setTimeout(() => {
            fetch(`/api/raids/search-organizers?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    // If no users found, show the manual invite form
                    if (data.length === 0) {
                        resultsDiv.classList.add('hidden');
                        emailInvitationDiv.classList.remove('hidden');
                    } else {
                        // If users found, hide manual form and list results
                        emailInvitationDiv.classList.add('hidden');
                        resultsDiv.innerHTML = data.map(user => `
                            <div class="p-3 hover:bg-gray-100 cursor-pointer border-b" 
                                 data-user-id="${user.id}" 
                                 data-user-name="${user.name}" 
                                 data-user-email="${user.email}">
                                <div class="font-medium">${user.name}</div>
                                <div class="text-sm text-gray-600">${user.email}</div>
                            </div>
                        `).join('');
                        resultsDiv.classList.remove('hidden');
                        
                        // Add click event to each result
                        resultsDiv.querySelectorAll('[data-user-id]').forEach(div => {
                            div.addEventListener('click', function() {
                                const id = this.getAttribute('data-user-id');
                                const name = this.getAttribute('data-user-name');
                                const email = this.getAttribute('data-user-email');
                                selectOrganizer(id, name, email);
                            });
                        });
                    }
                })
                .catch(error => console.error('Erreur:', error));
        }, 300);
    });

    // Handle user selection: Update hidden input and show visual badge
    function selectOrganizer(id, name, email) {
        organizerIdInput.value = id;
        selectedDiv.innerHTML = `
            <div class="flex items-center justify-between bg-green-100 p-3 rounded-lg">
                <div>
                    <div class="font-medium text-green-900">${name}</div>
                    <div class="text-sm text-green-700">${email}</div>
                </div>
                <button type="button" class="text-red-600 hover:text-red-800" onclick="clearSelection()">
                    ✕
                </button>
            </div>
        `;
        // Clear search UI
        searchInput.value = '';
        resultsDiv.classList.add('hidden');
        emailInvitationDiv.classList.add('hidden');
    }

    // Expose function to global scope for the 'X' button
    window.clearSelection = function() {
        organizerIdInput.value = '';
        selectedDiv.innerHTML = '';
    };
});
</script>
@endsection