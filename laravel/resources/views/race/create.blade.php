<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création de votre course</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #f3f4f6; } 
        .card { background-color: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn-brown { background-color: #3d2b1f; color: white; }
        /* Style pour la liste de suggestions */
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
        
        <h1 class="text-4xl font-bold text-[#44843c] mb-8">Création de votre course</h1>

        <div class="card w-full max-w-2xl p-8 mb-10">
            <form action="{{ route('race.store') }}" method="POST" class="space-y-4" autocomplete="off">
                @csrf

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold">Nom de la course *</label>
                        <input type="text" name="race_name" class="w-full border p-2 rounded" placeholder="Ex: Trail des Sapins" required>
                    </div>
                    <div>
                        <label class="block font-semibold">Raid associé</label>

                        <input type="text" value="{{ $raid->raid_name }}" class="w-full border p-2 rounded bg-gray-200 text-gray-600 cursor-not-allowed" disabled>

                        <input type="hidden" name="raid_id" value="{{ $raid->raid_id }}">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    {{-- RECHERCHE RESPONSABLE AVEC AUTO-COMPLETION --}}
                    <div class="relative">
                        <label class="block font-semibold">Responsable *</label>
                        <input type="text" id="search_member" class="w-full border p-2 rounded" placeholder="Tapez un nom..." required>
                        <input type="hidden" name="user_id" id="user_id_input" required>
                        <div id="suggestions" class="suggestions-list hidden"></div>
                    </div>

                    {{-- DIFFICULTE (CHAMP LIBRE) --}}
                    <div>
                        <label class="block font-semibold">Difficulté *</label>
                        <input type="text" name="race_difficulty" class="w-full border p-2 rounded" placeholder="Ex: Facile, Expert, 50km..." required>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold">Lieu de la course *</label>
                    <input type="text" name="race_address" class="w-full border p-2 rounded" placeholder="Ex: Forêt de Grimbosq" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-sm">Âge Minimum *</label>
                        <input type="number" name="race_min_age" value="0" class="w-full border p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block font-semibold text-sm">Âge Limite *</label>
                        <input type="number" name="race_limit_age" value="99" class="w-full border p-2 rounded" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold">Départ *</label>
                        <input type="datetime-local" name="race_start" class="w-full border p-2 rounded" required>
                    </div>
                    <div>
                        <label class="block font-semibold">Fin *</label>
                        <input type="datetime-local" name="race_end" class="w-full border p-2 rounded" required>
                    </div>
                </div>

                <hr class="my-4">

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block font-semibold text-sm">Réduction Licenciés *</label>
                        <input type="number" step="0.01" name="race_licprice" class="w-full border p-2 rounded" placeholder="€" required>
                    </div>
                    <div>
                        <label class="block font-semibold text-sm">Prix Repas *</label>
                        <input type="number" step="0.01" name="race_meal_price" class="w-full border p-2 rounded" placeholder="€" required>
                    </div>
                    <div>
                        <label class="block font-semibold text-sm">Âge Majorité *</label>
                        <input type="number" name="race_major_age" value="18" class="w-full border p-2 rounded" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-sm">Participants (Min/Max) *</label>
                        <div class="flex space-x-2">
                            <input type="number" name="race_min_participant" placeholder="Min" class="w-1/2 border p-2 rounded" required>
                            <input type="number" name="race_max_participant" placeholder="Max" class="w-1/2 border p-2 rounded" required>
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-sm">Équipes (Min/Max) *</label>
                        <div class="flex space-x-2">
                            <input type="number" name="race_min_team" placeholder="Min" class="w-1/2 border p-2 rounded" required>
                            <input type="number" name="race_max_team" placeholder="Max" class="w-1/2 border p-2 rounded" required>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-sm">Max participants par équipe *</label>
                    <input type="number" name="race_max_participant_team" class="w-full border p-2 rounded" required>
                </div>

                <div class="flex items-center space-x-2 pt-2">
                    <input type="checkbox" name="race_puce" value="1" id="puce">
                    <label for="puce" class="font-semibold">Puce électronique requise</label>
                </div>

                <div class="pt-6 flex justify-between items-center">
                    <a href="{{ route('raids.organizer') }}" class="text-gray-600 underline">Annuler</a>
                    <button type="submit" class="w-2/3 btn-brown font-bold py-3 rounded-lg hover:opacity-90 uppercase transition">
                        Enregistrer la course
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