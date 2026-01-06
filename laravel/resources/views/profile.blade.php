<!DOCTYPE html>
<head>
    <script src="https://cdn.tailwindcss.com">
        </script>
</head>
<body class="bg-[#fdf8f6] min-h-screen flex justify-center py-12 px-4">
<div class="w-full max-w-4xl">
        <h1 class="text-center text-5xl font-bold text-[#4a342e] mb-10">
            Mon compte
        </h1>

        <div class="bg-white rounded-md shadow-sm p-10 md:p-16">
            
            <div class="mb-8 flex items-center gap-6">
                <div class="shrink-0">
                    @if(isset($user->profile_photo_path) && $user->profile_photo_path)
                        <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Avatar" class="w-24 h-24 rounded-full object-cover shadow-md">
                    @else
                        <div class="w-24 h-24 rounded-full bg-[#4a342e] flex items-center justify-center shadow-md">
                            <span class="text-white text-3xl font-bold uppercase">
                                {{ substr($user->user_firstname, 0, 1) }}{{ substr($user->user_name, 0, 1) }}
                            </span>
                        </div>
                    @endif
                </div>
                <div>
                    <p class="font-bold text-3xl text-[#4a342e]">{{ $user->user_firstname }} {{ $user->user_name }}</p>
                    @if($isEditing ?? false)
                        <span class="text-sm text-orange-600 font-medium italic">Mode modification activé</span>
                    @endif
                </div>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="space-y-6 text-gray-800">
                    
                    @if($isEditing ?? false)
                        <div class="grid grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                            <div>
                                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Prénom</label>
                                <input type="text" name="user_firstname" value="{{ old('user_firstname', $user->user_firstname) }}" class="w-full border-gray-300 rounded px-3 py-2 text-sm focus:ring-[#4a342e] focus:border-[#4a342e]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Nom</label>
                                <input type="text" name="user_name" value="{{ old('user_name', $user->user_name) }}" class="w-full border-gray-300 rounded px-3 py-2 text-sm focus:ring-[#4a342e] focus:border-[#4a342e]">
                            </div>
                        </div>
                    @endif

                    {{-- Informations --}}
                    <div class="space-y-4">
                        <div>
                            <p><span class="font-bold">Né(e) le :</span> {{ $user->user_birth_date ? $user->user_birth_date->format('d/m/Y') : 'Non renseigné' }}</p>
                            @if($isEditing ?? false)
                                <input type="date" name="user_birth_date" value="{{ old('user_birth_date', $user->user_birth_date ? $user->user_birth_date->format('Y-m-d') : '') }}" class="mt-1 border-gray-300 rounded px-2 py-1 text-sm w-full max-w-xs">
                            @endif
                        </div>
                        
                        <div>
                            <p><span class="font-bold">Adresse :</span> {{ $user->user_address ?? '123 rue Bidon' }}</p>
                            @if($isEditing ?? false)
                                <input type="text" name="user_address" value="{{ old('user_address', $user->user_address) }}" class="mt-1 w-full border-gray-300 rounded px-2 py-1 text-sm" placeholder="Nouvelle adresse...">
                            @endif
                        </div>

                        <div>
                            <p><span class="font-bold">Téléphone :</span> {{ $user->user_phone ?? 'Non renseigné' }}</p>
                            @if($isEditing ?? false)
                                <input 
                                        type="text" name="user_phone" value="{{ old('user_phone', $user->user_phone) }}" maxlength="10" placeholder="Ex: 0601020304" class="mt-1 border-gray-300 rounded px-2 py-1 text-sm w-full max-w-xs focus:ring-[#4a342e] focus:border-[#4a342e]">
                                    @error('user_phone')
                                        <span class="text-red-600 text-xs block mt-1">{{ $message }}</span>
                                    @enderror                            
                                    @endif
                        </div>
                        
                        <div>
                            <p><span class="font-bold">Adresse mail :</span> {{ $user->user_email }}</p>
                            @if($isEditing ?? false)
                                <input type="email" name="user_email" value="{{ old('user_email', $user->user_email) }}" class="mt-1 w-full border-gray-300 rounded px-2 py-1 text-sm">
                            @endif
                        </div>

                        @php $userClub = $user->clubs->first(); @endphp
                        <div>
                            <p><span class="font-bold">Numéro de licencié :</span> 
                                <span class="text-blue-700 font-medium">{{ $userClub && $userClub->pivot ? $userClub->pivot->memb_license_number : 'Non licencié' }}</span>
                            </p>
                            @if($isEditing ?? false)
                                <input type="text" name="license_number" value="{{ old('license_number', $userClub && $userClub->pivot ? $userClub->pivot->memb_license_number : '') }}" class="mt-1 border-gray-300 rounded px-2 py-1 text-sm w-full max-w-xs" placeholder="N° licence...">
                            @endif
                        </div>
                        
                        <p><span class="font-bold">Nom du club :</span> {{ $userClub ? $userClub->club_name : "Aucun club affilié" }}</p>
                    </div>
                </div>

                <div class="mt-12 flex flex-col items-start gap-4">
                    @if($isEditing ?? false)
                        <button type="submit" class="w-64 py-2 px-4 bg-green-600 text-white rounded-md font-medium hover:bg-green-700 transition shadow-md">
                            Enregistrer les modifications
                        </button>
                        <a href="{{ route('dashboard') }}" class="w-64 py-2 px-4 border border-gray-400 rounded-md text-gray-700 hover:bg-gray-50 transition font-medium text-center">
                            Annuler
                        </a>
                    @else
                        <a href="{{ route('profile.edit') }}" class="w-64 py-2 px-4 bg-[#4a342e] text-white rounded-md font-medium hover:opacity-90 transition text-center shadow-md">
                            Modifier mes informations
                        </a>

                        <button type="button" onclick="document.getElementById('logout-form').submit();" class="w-64 py-2 px-4 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition font-medium">
                            Se déconnecter
                        </button>

                        <button type="button" onclick="if(confirm('Attention : Cette action est irréversible. Confirmer la suppression du compte ?')) document.getElementById('delete-form').submit();" class="w-64 py-2 px-4 bg-[#c02626] text-white rounded-md font-medium hover:bg-red-700 transition shadow-md">
                            Supprimer mon compte
                        </button>
                    @endif
                </div>
            </form>

            {{-- History Section --}}
            <hr class="my-10 border-gray-200">

            <div class="mt-8">
                <h2 class="text-2xl font-bold text-[#4a342e] mb-6">Historique de vos courses</h2>

                @if($participations->isEmpty())
                    <div class="text-center py-8 text-gray-500">
                        <p class="text-lg">Vous n'avez participé à aucune course pour le moment.</p>
                    </div>
                @else
                    {{-- Boucle sur chaque raid --}}
                    @foreach($participations as $raidId => $teams)
                        @php
                            $firstTeam = $teams->first();
                            $raid = $firstTeam->race->raid ?? null;
                        @endphp

                        {{-- En-tête du raid --}}
                        <div class="mb-8">
                            <div class="bg-gradient-to-r from-[#4a342e] to-[#6b4f45] text-white px-6 py-4 rounded-t-lg shadow-md">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-xl font-bold">{{ $raid->raid_name ?? 'Raid inconnu' }}</h3>
                                        @if($raid)
                                            <p class="text-sm text-gray-200 mt-1">
                                                📍 {{ $raid->raid_address }} 
                                                <span class="mx-2">•</span>
                                                📅 {{ \Carbon\Carbon::parse($raid->raid_start)->format('d/m/Y') }}
                                            </p>
                                        @endif
                                    </div>
                                    <span class="bg-white text-[#4a342e] px-3 py-1 rounded-full text-sm font-semibold">
                                        {{ $teams->count() }} course{{ $teams->count() > 1 ? 's' : '' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Tableau des courses de ce raid --}}
                            <div class="overflow-x-auto rounded-b-lg border border-t-0 border-gray-200 shadow-sm">
                                <table class="w-full">
                                    <thead class="bg-gray-100 border-b border-gray-200">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Course</th>
                                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Équipe</th>
                                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Points</th>
                                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Temps</th>
                                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Classement</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($teams as $team)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-4 py-3 text-sm text-gray-900">
                                                <div class="font-medium">{{ $team->race->race_name ?? 'Course introuvable' }}</div>
                                                <div class="text-xs text-gray-500">{{ $team->race->race_difficulty ?? '' }}</div>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-900">
                                                {{ $team->team_name ?? 'Nom d\'équipe introuvable' }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    {{ $team->team_total_point ?? 0 }} pts
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-center text-sm text-gray-600">
                                                {{ $team->formatted_time ?? '00:00:00' }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                @if($team->rank == 1)
                                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-yellow-400 text-yellow-900 font-bold text-lg shadow-md">
                                                        🏆
                                                    </span>
                                                @elseif($team->rank == 2)
                                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-300 text-gray-800 font-bold text-sm shadow-sm">
                                                        {{ $team->rank }}
                                                    </span>
                                                @elseif($team->rank == 3)
                                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-orange-400 text-orange-900 font-bold text-sm shadow-sm">
                                                        {{ $team->rank }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 text-gray-600 font-semibold text-sm">
                                                        {{ $team->rank }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
    <form id="delete-form" action="{{ route('profile.destroy') }}" method="POST" class="hidden">@csrf @method('DELETE')</form>

</body>
</html>