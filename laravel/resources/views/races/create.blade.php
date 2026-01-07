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
    </style>
</head>
<body class="flex flex-col min-h-screen">

    @include('components.header')

    <main class="flex-grow flex flex-col items-center py-10 px-4">
@if(session('success'))
    <div class="max-w-2xl w-full mx-auto mt-6 p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200" role="alert">
        <div class="flex items-center">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            <span class="font-bold">Succès !</span>&nbsp;{{ session('success') }}
        </div>
    </div>
@endif
        
        <h1 class="text-4xl font-bold text-[#44843c] mb-8">Création de votre course</h1>


        <div class="card w-full max-w-2xl p-8 mb-10">
            <form action="{{ route('race.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold">Nom de la course *</label>
                        <input type="text" name="race_name" class="w-full border p-2 rounded" placeholder="Ex: Trail des Sapins" required>
                    </div>
                    <div>
                        <label class="block font-semibold">Raid associé *</label>
                        <select name="raid_id" class="w-full border p-2 rounded" required>
                            <option value="" disabled selected>Choisir un Raid</option>
                            @foreach($raids as $raid)
                                <option value="{{ $raid->raid_id }}">{{ $raid->raid_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold">Responsable *</label>
                        <select name="user_id" class="w-full border p-2 rounded" required>
                            @foreach($membres as $membre)
                                <option value="{{ $membre->user_id }}">{{ $membre->user_firstname }} {{ $membre->user_lastname }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold">Difficulté *</label>
                        <select name="race_difficulty" class="w-full border p-2 rounded" required>
                            @foreach($difficulties as $level)
                                <option value="{{ $level }}">{{ $level }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                                <div>
    <label class="block font-semibold">Lieu de la course *</label>
    <input type="text" name="race_address" class="w-full border p-2 rounded" placeholder="Ex: Forêt de Grimbosq" required>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block font-semibold text-sm">Âge Minimum</label>
        <input type="number" name="race_min_age" value="0" class="w-full border p-2 rounded">
    </div>
    <div>
        <label class="block font-semibold text-sm">Âge Limite</label>
        <input type="number" name="race_limit_age" value="99" class="w-full border p-2 rounded">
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
                        <label class="block font-semibold text-sm">Réduction Licenciés</label>
                        <input type="number" step="0.01" name="race_licprice" class="w-full border p-2 rounded" placeholder="€">
                    </div>
                    <div>
                        <label class="block font-semibold text-sm">Prix Repas</label>
                        <input type="number" step="0.01" name="race_meal_price" class="w-full border p-2 rounded" placeholder="€">
                    </div>
                    <div>
                        <label class="block font-semibold text-sm">Âge Majorité</label>
                        <input type="number" name="race_major_age" class="w-full border p-2 rounded" placeholder="18">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-sm">Participants (Min/Max)</label>
                        <div class="flex space-x-2">
                            <input type="number" name="race_min_participant" placeholder="Min" class="w-1/2 border p-2 rounded">
                            <input type="number" name="race_max_participant" placeholder="Max" class="w-1/2 border p-2 rounded">
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-sm">Équipes (Min/Max)</label>
                        <div class="flex space-x-2">
                            <input type="number" name="race_min_team" placeholder="Min" class="w-1/2 border p-2 rounded">
                            <input type="number" name="race_max_team" placeholder="Max" class="w-1/2 border p-2 rounded">
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-sm">Max participants par équipe</label>
                    <input type="number" name="race_max_participant_team" class="w-full border p-2 rounded">
                </div>

                <div class="flex items-center space-x-2 pt-2">
                    <input type="checkbox" name="race_puce" value="1" id="puce">
                    <label for="puce" class="font-semibold">Puce électronique requise</label>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full btn-brown font-bold py-3 rounded-lg hover:opacity-90 uppercase transition">
                        Enregistrer la course
                    </button>
                </div>
            </form>
        </div>
    </main>

    @include('components.footer')

</body>
</html>