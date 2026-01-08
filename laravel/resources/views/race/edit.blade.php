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

        <div class="card w-full max-w-2xl p-8 mb-10">
            <form action="{{ route('race.update', $race->race_id) }}" method="POST" class="space-y-4" autocomplete="off">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold">Nom de la course *</label>
                        <input type="text" name="race_name" value="{{ old('race_name', $race->race_name) }}" class="w-full border p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block font-semibold">Raid associé</label>
                        <input type="text" value="{{ $race->raid->raid_name }}" class="w-full border p-2 rounded bg-gray-200 text-gray-600 cursor-not-allowed" disabled>
                        <input type="hidden" name="raid_id" value="{{ $race->raid_id }}">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    {{-- RECHERCHE RESPONSABLE AVEC AUTO-COMPLETION --}}
                   <div class="relative">
                        <label class="block font-semibold">Responsable *</label>
                        
                        {{-- MODIFICATION ICI : On utilise un ternaire (condition ? vrai : faux) pour éviter le crash --}}
                        <input type="text" id="search_member" 
                            value="{{ $race->user ? $race->user->user_firstname . ' ' . $race->user->user_name : '' }}" 
                            class="w-full border p-2 rounded" placeholder="Tapez un nom..." required>
                            
                        <input type="hidden" name="user_id" id="user_id_input" value="{{ $race->user_id ?? '' }}" required>
                        
                        <div id="suggestions" class="suggestions-list hidden"></div>
                    </div>

                    {{-- DIFFICULTE (CHAMP LIBRE) --}}
                    <div>
                        <label class="block font-semibold">Difficulté *</label>
                        <input type="text" name="race_difficulty" value="{{ old('race_difficulty', $race->race_difficulty) }}" class="w-full border p-2 rounded" required>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold">Lieu de la course *</label>
                    <input type="text" name="race_address" value="{{ old('race_address', $race->race_address) }}" class="w-full border p-2 rounded" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-sm">Âge Minimum *</label>
                        <input type="number" name="race_min_age" value="{{ old('race_min_age', $race->race_min_age) }}" class="w-full border p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block font-semibold text-sm">Âge Limite *</label>
                        <input type="number" name="race_limit_age" value="{{ old('race_limit_age', $race->race_limit_age) }}" class="w-full border p-2 rounded" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold">Départ *</label>
                        <input type="datetime-local" name="race_start" value="{{ old('race_start', $race->race_start->format('Y-m-d\TH:i')) }}" class="w-full border p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block font-semibold">Fin *</label>
                        <input type="datetime-local" name="race_end" value="{{ old('race_end', $race->race_end->format('Y-m-d\TH:i')) }}" class="w-full border p-2 rounded" required>
                    </div>
                </div>

                <hr class="my-4">

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block font-semibold text-sm">Réduction Licenciés *</label>
                        <input type="number" step="0.01" name="race_licprice" value="{{ old('race_licprice', $race->race_licprice) }}" class="w-full border p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block font-semibold text-sm">Prix Repas *</label>
                        <input type="number" step="0.01" name="race_meal_price" value="{{ old('race_meal_price', $race->race_meal_price) }}" class="w-full border p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block font-semibold text-sm">Âge Majorité *</label>
                        <input type="number" name="race_major_age" value="{{ old('race_major_age', $race->race_major_age) }}" class="w-full border p-2 rounded" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-sm">Participants (Min/Max) *</label>
                        <div class="flex space-x-2">
                            <input type="number" name="race_min_participant" value="{{ old('race_min_participant', $race->race_min_participant) }}" placeholder="Min" class="w-1/2 border p-2 rounded" required>
                            <input type="number" name="race_max_participant" value="{{ old('race_max_participant', $race->race_max_participant) }}" placeholder="Max" class="w-1/2 border p-2 rounded" required>
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-sm">Équipes (Min/Max) *</label>
                        <div class="flex space-x-2">
                            <input type="number" name="race_min_team" value="{{ old('race_min_team', $race->race_min_team) }}" placeholder="Min" class="w-1/2 border p-2 rounded" required>
                            <input type="number" name="race_max_team" value="{{ old('race_max_team', $race->race_max_team) }}" placeholder="Max" class="w-1/2 border p-2 rounded" required>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-sm">Max participants par équipe *</label>
                    <input type="number" name="race_max_participant_team" value="{{ old('race_max_participant_team', $race->race_max_participant_team) }}" class="w-full border p-2 rounded" required>
                </div>

                <div class="flex items-center space-x-2 pt-2">
                    <input type="checkbox" name="race_puce" value="1" id="puce" {{ old('race_puce', $race->race_puce) ? 'checked' : '' }}>
                    <label for="puce" class="font-semibold">Puce électronique requise</label>
                </div>

                <div class="pt-6 flex justify-between items-center">
                    <a href="{{ route('raids.organizer') }}" class="text-gray-600 underline">Annuler</a>
                    <button type="submit" class="w-2/3 btn-brown font-bold py-3 rounded-lg hover:opacity-90 uppercase transition">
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