<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Mon Compte</title>
</head>
<body class="bg-[#fdf8f6] min-h-screen flex justify-center py-12 px-4">

    <div class="w-full max-w-2xl">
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

            {{-- History --}}
            <hr class="my-8 border-gray-100">

            <div class="mt-10">
                <h3 class="font-bold mb-3 text-gray-900 text-lg border-b border-[#4a342e] w-fit pr-4">Historique des raids :</h3>
                <ul class="space-y-2 text-gray-700 italic">
                    @forelse($user->teams ?? [] as $team)
                        @if($team->race && $team->race->raid_id)
                            <li class="list-disc ml-5">
                                <span class="font-semibold not-italic text-gray-900">{{ $team->race->race_name }}</span> 
                                (Équipe: {{ $team->team_name }})
                            </li>
                        @endif
                    @empty
                        <li class="text-gray-400">Aucun raid enregistré dans l'historique.</li>
                    @endforelse
                </ul>
            </div>

            <div class="mt-10">
                <h3 class="font-bold mb-3 text-gray-900 text-lg border-b border-[#4a342e] w-fit pr-4">Historique des courses :</h3>
                <ul class="space-y-2 text-gray-700 italic">
                    @forelse($user->teams ?? [] as $team)
                        @if($team->race)
                            <li class="list-disc ml-5">
                                <span class="font-semibold not-italic text-gray-900">{{ $team->race->race_name }}</span> 
                                — Temps : {{ $team->team_total_time ?? '--' }} min
                            </li>
                        @endif
                    @empty
                        <li class="text-gray-400">Aucune course enregistrée dans l'historique.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
    <form id="delete-form" action="{{ route('profile.destroy') }}" method="POST" class="hidden">@csrf @method('DELETE')</form>

</body>
</html>