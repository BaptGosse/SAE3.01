@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8 max-w-4xl">
    
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Modifier le raid</h1>
        <p class="text-gray-600 mt-1">Modifiez les informations de votre raid</p>
    </div>

    <form action="{{ route('raids.update', $raid) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-md p-8">
        @csrf
        @method('PATCH')

        {{-- Informations générales --}}
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 pb-2 border-b">Informations générales</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nom du raid --}}
                <div class="md:col-span-2">
                    <label for="raid_name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom du raid <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="raid_name" 
                           name="raid_name" 
                           value="{{ old('raid_name', $raid->raid_name) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_name') border-red-500 @enderror"
                           maxlength="32"
                           required>
                    @error('raid_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Responsable du raid --}}
                <div class="md:col-span-2">
                    <label for="organizer_search" class="block text-sm font-medium text-gray-700 mb-2">
                        Responsable du raid <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="organizer_search" 
                           placeholder="Rechercher un utilisateur..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <input type="hidden" id="organizer_id" name="organizer_id" value="{{ old('organizer_id', $raid->user_id) }}">
                    <div id="organizer_results" class="mt-2 border border-gray-200 rounded-lg hidden max-h-48 overflow-y-auto"></div>
                    <div id="selected_organizer" class="mt-2">
                        @if($raid->organizer)
                            <div class="flex items-center justify-between bg-green-100 p-3 rounded-lg">
                                <div>
                                    <div class="font-medium text-green-900">{{ $raid->organizer->user_firstname }} {{ $raid->organizer->user_name }}</div>
                                    <div class="text-sm text-green-700">{{ $raid->organizer->user_email }}</div>
                                </div>
                                <button type="button" onclick="clearSelection()" 
                                        class="text-red-600 hover:text-red-800">
                                    ✕
                                </button>
                            </div>
                        @endif
                    </div>
                    
                    {{-- Invitation par email si non trouvé --}}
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

                {{-- Lieu du raid --}}
                <div class="md:col-span-2">
                    <label for="raid_address" class="block text-sm font-medium text-gray-700 mb-2">
                        Lieu du raid
                    </label>
                    <input type="text" 
                           id="raid_address" 
                           name="raid_address" 
                           value="{{ old('raid_address', $raid->raid_address) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_address') border-red-500 @enderror"
                           maxlength="64">
                    @error('raid_address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Dates --}}
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 pb-2 border-b">Dates</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Début inscriptions --}}
                <div>
                    <label for="raid_start_insc" class="block text-sm font-medium text-gray-700 mb-2">
                        Début des inscriptions <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="raid_start_insc" 
                           name="raid_start_insc" 
                           value="{{ old('raid_start_insc', $raid->raid_start_insc->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_start_insc') border-red-500 @enderror"
                           required>
                    @error('raid_start_insc')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Fin inscriptions --}}
                <div>
                    <label for="raid_end_insc" class="block text-sm font-medium text-gray-700 mb-2">
                        Fin des inscriptions <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="raid_end_insc" 
                           name="raid_end_insc" 
                           value="{{ old('raid_end_insc', $raid->raid_end_insc->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_end_insc') border-red-500 @enderror"
                           required>
                    @error('raid_end_insc')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Début du raid --}}
                <div>
                    <label for="raid_start" class="block text-sm font-medium text-gray-700 mb-2">
                        Début du raid <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="raid_start" 
                           name="raid_start" 
                           value="{{ old('raid_start', $raid->raid_start->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_start') border-red-500 @enderror"
                           required>
                    @error('raid_start')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Fin du raid --}}
                <div>
                    <label for="raid_end" class="block text-sm font-medium text-gray-700 mb-2">
                        Fin du raid <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="raid_end" 
                           name="raid_end" 
                           value="{{ old('raid_end', $raid->raid_end->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_end') border-red-500 @enderror"
                           required>
                    @error('raid_end')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Contact et informations complémentaires --}}
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 pb-2 border-b">Contact et informations</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Contact --}}
                <div class="md:col-span-2">
                    <label for="raid_contact_info" class="block text-sm font-medium text-gray-700 mb-2">
                        Contact (email ou téléphone) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="raid_contact_info" 
                           name="raid_contact_info" 
                           value="{{ old('raid_contact_info', $raid->raid_contact_info) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_contact_info') border-red-500 @enderror"
                           maxlength="64"
                           placeholder="contact@example.com ou 06 12 34 56 78"
                           required>
                    @error('raid_contact_info')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Site web --}}
                <div class="md:col-span-2">
                    <label for="raid_website" class="block text-sm font-medium text-gray-700 mb-2">
                        Site web
                    </label>
                    <input type="url" 
                           id="raid_website" 
                           name="raid_website" 
                           value="{{ old('raid_website', $raid->raid_website) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_website') border-red-500 @enderror"
                           maxlength="255"
                           placeholder="https://example.com">
                    @error('raid_website')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Illustration --}}
                <div class="md:col-span-2">
                    <label for="raid_image" class="block text-sm font-medium text-gray-700 mb-2">
                        Illustration du raid
                    </label>
                    
                    @if($raid->raid_image)
                        <div class="mb-4 flex items-center gap-4">
                            <img src="{{ asset('images/raids/' . $raid->raid_image) }}" 
                                 alt="Image actuelle" 
                                 class="w-32 h-32 object-cover rounded-lg border border-gray-300">
                            <div>
                                <p class="text-sm text-gray-600 mb-2">Image actuelle</p>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" 
                                           name="remove_image" 
                                           value="1"
                                           class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                    <span class="text-sm text-red-600">Supprimer l'image</span>
                                </label>
                            </div>
                        </div>
                    @endif
                    
                    <input type="file" 
                           id="raid_image" 
                           name="raid_image" 
                           accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_image') border-red-500 @enderror">
                    <p class="text-gray-500 text-xs mt-1">
                        {{ $raid->raid_image ? 'Choisir une nouvelle image' : 'Formats acceptés' }} : JPEG, JPG, PNG, GIF, WEBP (max 2 Mo)
                    </p>
                    @error('raid_image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Boutons d'action --}}
        <div class="flex justify-between items-center pt-6 border-t">
            <a href="{{ route('raids.index') }}" 
               class="text-gray-600 hover:text-gray-900 transition">
                ← Annuler
            </a>
            <button type="submit" 
                    class="bg-green-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-green-700 transition">
                Enregistrer les modifications
            </button>
        </div>
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('organizer_search');
    const resultsDiv = document.getElementById('organizer_results');
    const selectedDiv = document.getElementById('selected_organizer');
    const organizerIdInput = document.getElementById('organizer_id');
    const emailInvitationDiv = document.getElementById('email_invitation');
    let searchTimeout;

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length < 2) {
            resultsDiv.classList.add('hidden');
            emailInvitationDiv.classList.add('hidden');
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch(`/api/raids/search-organizers?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length === 0) {
                        resultsDiv.classList.add('hidden');
                        emailInvitationDiv.classList.remove('hidden');
                    } else {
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
                        
                        // Ajouter les événements de clic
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
        searchInput.value = '';
        resultsDiv.classList.add('hidden');
        emailInvitationDiv.classList.add('hidden');
    }

    window.clearSelection = function() {
        organizerIdInput.value = '';
        selectedDiv.innerHTML = '';
    };
});
</script>
@endsection