<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la course</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #f3f4f6; } 
        .card { background-color: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn-brown { background-color: #5D4037; color: white; }
        .suggestions-list {
            position: absolute;
            background: white;
            border: 1px solid #e5e7eb;
            width: 100%;
            z-index: 50;
            max-height: 200px;
            overflow-y: auto;
            border-radius: 0.375rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .suggestion-item { padding: 0.5rem; cursor: pointer; }
        .suggestion-item:hover { background-color: #f3f4f6; }
    </style>
</head>
<body class="flex flex-col min-h-screen">

    @include('components.header')

    <main class="flex-grow flex flex-col items-center py-10 px-4">
        
        <h1 class="text-4xl font-bold text-[#44843C] mb-8">Modifier : {{ $race->race_name }}</h1>

        <div class="card w-full max-w-6xl p-8 mb-10">
            <form action="{{ route('race.update', $race->race_id) }}" method="POST" class="space-y-6" autocomplete="off">
                @csrf
                @method('PUT')

                {{-- Ligne 1 : Infos Générales (3 colonnes) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block font-semibold mb-1">Nom de la course *</label>
                        <input type="text" name="race_name" value="{{ old('race_name', $race->race_name) }}" class="w-full border p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Raid associé</label>
                        <input type="text" value="{{ $race->raid->raid_name }}" class="w-full border p-2 rounded bg-gray-200 text-gray-600 cursor-not-allowed" disabled>
                        <input type="hidden" name="raid_id" value="{{ $race->raid_id }}">
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $race->raid->raid_start->format('d/m/Y') }} au {{ $race->raid->raid_end->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="relative">
                        <label class="block font-semibold mb-1">Responsable *</label>
                        <input type="text" id="search_member" 
                            value="{{ $race->user ? $race->user->user_firstname . ' ' . $race->user->user_name : '' }}" 
                            class="w-full border p-2 rounded" placeholder="Tapez un nom..." required>
                        <input type="hidden" name="user_id" id="user_id_input" value="{{ $race->user_id ?? '' }}" required>
                        <div id="suggestions" class="suggestions-list hidden"></div>
                    </div>
                </div>

                {{-- Ligne 2 : Détails techniques (3 colonnes) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block font-semibold mb-1">Type de course *</label>
                        <select name="race_type" id="race_type" class="w-full border p-2 rounded" required>
                            <option value="Loisir" {{ old('race_type', $race->race_type) == 'Loisir' ? 'selected' : '' }}>Loisir</option>
                            <option value="Compet" {{ old('race_type', $race->race_type) == 'Compet' ? 'selected' : '' }}>Compétition</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Difficulté *</label>
                        <input type="text" name="race_difficulty" value="{{ old('race_difficulty', $race->race_difficulty) }}" class="w-full border p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Lieu de la course *</label>
                        <input type="text" name="race_address" value="{{ old('race_address', $race->race_address) }}" class="w-full border p-2 rounded" required>
                    </div>
                </div>

                {{-- Ligne 3 : Dates (2 colonnes) --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block font-semibold mb-1">Départ *</label>
                        <input type="datetime-local" name="race_start" 
                               min="{{ $race->raid->raid_start->format('Y-m-d\TH:i') }}" 
                               max="{{ $race->raid->raid_end->format('Y-m-d\TH:i') }}"
                               value="{{ old('race_start', $race->race_start->format('Y-m-d\TH:i')) }}" 
                               class="w-full border p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Fin *</label>
                        <input type="datetime-local" name="race_end" 
                               min="{{ $race->raid->raid_start->format('Y-m-d\TH:i') }}" 
                               max="{{ $race->raid->raid_end->format('Y-m-d\TH:i') }}"
                               value="{{ old('race_end', $race->race_end->format('Y-m-d\TH:i')) }}" 
                               class="w-full border p-2 rounded" required>
                    </div>
                </div>

                {{-- Bloc : Règles d'âge (3 colonnes) --}}
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div class="flex justify-between items-center mb-3">
                        <label class="block font-semibold">Règles d'âge</label>
                        <span class="text-xs text-gray-500">Définissez les limites d'âge pour cette épreuve.</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-1">Âge Minimum *</label>
                            <input type="number" name="race_min_age" value="{{ old('race_min_age', $race->race_min_age) }}" class="w-full border p-2 rounded" required>
                        </div>
                        <div>
<<<<<<< HEAD
                            <label class="block text-sm font-medium mb-1">Âge d'autonomie *</label>
                            <input type="number" name="race_limit_age" value="{{ old('race_limit_age', $race->race_limit_age) }}" class="w-full border p-2 rounded" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Âge Majorité (Tarif adulte) *</label>
                            <input type="number" name="race_major_age" value="{{ old('race_major_age', $race->race_major_age) }}" class="w-full border p-2 rounded" required>
                        </div>
                        
=======
                            <label class="block text-sm font-medium mb-1">Âge Majorité (Tarif adulte) *</label>
                            <input type="number" name="race_major_age" value="{{ old('race_major_age', $race->race_major_age) }}" class="w-full border p-2 rounded" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Âge Limite *</label>
                            <input type="number" name="race_limit_age" value="{{ old('race_limit_age', $race->race_limit_age) }}" class="w-full border p-2 rounded" required>
                        </div>
>>>>>>> origin/stable
                    </div>
                </div>

                <hr class="border-gray-200">

                {{-- Ligne 4 : Tarifs (4 colonnes) --}}
                <div>
                    <h3 class="font-bold text-gray-700 mb-3">Tarification</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div>
                            <label class="block font-semibold text-sm mb-1">Prix Mineurs (€) *</label>
                            <input type="number" step="0.01" name="race_price_minor" value="{{ old('race_price_minor', $race->race_price_minor) }}" class="w-full border p-2 rounded" required>
                        </div>
                        <div>
                            <label class="block font-semibold text-sm mb-1">Prix Adultes (€) *</label>
                            <input type="number" step="0.01" name="race_price_adult" value="{{ old('race_price_adult', $race->race_price_adult) }}" class="w-full border p-2 rounded" required>
                        </div>
                        <div>
<<<<<<< HEAD
                            <label class="block font-semibold text-sm mb-1">Prix Licenciés (€) *</label>
=======
                            <label class="block font-semibold text-sm mb-1">Réduction Licenciés (€) *</label>
>>>>>>> origin/stable
                            <input type="number" step="0.01" name="race_licprice" value="{{ old('race_licprice', $race->race_licprice) }}" class="w-full border p-2 rounded" required>
                        </div>
                        <div>
                            <label class="block font-semibold text-sm mb-1">Prix Repas (€) *</label>
                            <input type="number" step="0.01" name="race_meal_price" value="{{ old('race_meal_price', $race->race_meal_price) }}" class="w-full border p-2 rounded" required>
                        </div>
                    </div>
                </div>

                {{-- Ligne 5 : Participants et Équipes (3 colonnes) --}}
                <div>
                    <h3 class="font-bold text-gray-700 mb-3">Quotas & Équipes</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block font-semibold text-sm mb-1">Participants (Min / Max) *</label>
                            <div class="flex space-x-2">
                                <input type="number" name="race_min_participant" value="{{ old('race_min_participant', $race->race_min_participant) }}" placeholder="Min" class="w-1/2 border p-2 rounded" required>
                                <input type="number" name="race_max_participant" value="{{ old('race_max_participant', $race->race_max_participant) }}" placeholder="Max" class="w-1/2 border p-2 rounded" required>
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold text-sm mb-1">Équipes (Min / Max) *</label>
                            <div class="flex space-x-2">
                                <input type="number" name="race_min_team" value="{{ old('race_min_team', $race->race_min_team) }}" placeholder="Min" class="w-1/2 border p-2 rounded" required>
                                <input type="number" name="race_max_team" value="{{ old('race_max_team', $race->race_max_team) }}" placeholder="Max" class="w-1/2 border p-2 rounded" required>
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold text-sm mb-1">Pers. par équipe (Max) *</label>
                            <input type="number" name="race_max_participant_team" value="{{ old('race_max_participant_team', $race->race_max_participant_team) }}" class="w-full border p-2 rounded" required>
                        </div>
                    </div>
                </div>

                {{-- Puce et Alertes --}}
                <div class="flex items-center space-x-2 bg-gray-50 p-3 rounded border border-gray-200 w-fit">
                    <input type="checkbox" name="race_puce" value="1" id="puce" {{ old('race_puce', $race->race_puce) ? 'checked' : '' }} class="w-5 h-5 text-[#5D4037]">
                    <label for="puce" class="font-semibold cursor-pointer select-none">Puce électronique requise</label>
                </div>

                <div id="license-warning" class="hidden p-4 bg-orange-50 border-l-4 border-orange-500 text-orange-700 rounded shadow-sm">
                    <p class="font-bold">Attention : Licence obligatoire</p>
                    <p class="text-sm">En mode "Compétition" ou avec puce électronique, la licence sera exigée à l'inscription.</p>
                </div>

                <div class="pt-6 flex justify-end items-center gap-4">
                    <a href="{{ route('raids.organizer') }}" class="text-gray-600 hover:text-gray-900 underline">Annuler</a>
                    <button type="submit" class="btn-brown font-bold py-3 px-8 rounded-lg hover:opacity-90 uppercase transition shadow-md">
                        Modifier la course
                    </button>
                </div>
            </form>
        </div>
    </main>

    @include('components.footer')

    <script>
        const members = @json($membres); 
        const searchInput = document.getElementById('search_member');
        const hiddenInput = document.getElementById('user_id_input');
        const suggestionsBox = document.getElementById('suggestions');
        
        const typeSelect = document.getElementById('race_type');
        const puceCheckbox = document.getElementById('puce');
        const warningBox = document.getElementById('license-warning');

        function checkLicenseWarning() {
            if (typeSelect.value === 'Compet' || puceCheckbox.checked) {
                warningBox.classList.remove('hidden');
            } else {
                warningBox.classList.add('hidden');
            }
        }

        typeSelect.addEventListener('change', checkLicenseWarning);
        puceCheckbox.addEventListener('change', checkLicenseWarning);
        
        // Exécution immédiate pour l'edit
        checkLicenseWarning();

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            suggestionsBox.innerHTML = '';
            
            if (query.length < 1) {
                suggestionsBox.classList.add('hidden');
                return;
            }
            const filtered = members.filter(m => 
                m.user_firstname.toLowerCase().includes(query) || 
                m.user_name.toLowerCase().includes(query)
            );

            if (filtered.length > 0) {
                suggestionsBox.classList.remove('hidden');
                filtered.forEach(member => {
                    const div = document.createElement('div');
                    div.classList.add('suggestion-item');
                    div.textContent = `${member.user_firstname} ${member.user_name}`;
                    div.onclick = function() {
                        searchInput.value = `${member.user_firstname} ${member.user_name}`;
                        hiddenInput.value = member.user_id;
                        suggestionsBox.classList.add('hidden');
                    };
                    suggestionsBox.appendChild(div);
                });
            } else {
                suggestionsBox.classList.add('hidden');
            }
        });

        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
                suggestionsBox.classList.add('hidden');
            }
        });
    </script>

</body>
</html>