@extends('layouts.app')

@section('content')
    
    <div style="background: red; color: white; padding: 10px; z-index: 9999; position: relative;">
        DEBUG : Laravel a trouvé {{ count($raids) }} raids et {{ count($races) }} courses.
    </div>

    {{-- === ZONE HERO (Bannière du haut) === --}}
    <div class="relative bg-green-800 text-white overflow-hidden">
        {{-- Image de fond (optionnel, sinon fond vert uni) --}}
        <img src="{{ asset('images/orientation.gif') }}"
         alt="Animation course d'orientation" 
         class="absolute inset-0 w-full h-full object-cover">
        
        <div class="relative container mx-auto px-6 py-16 text-center md:text-left">
            @auth
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Bonjour {{ auth()->user()->user_firstname }} !
                </h1>
                <p class="text-xl mb-6 text-gray-200">
                    Prêt à relever un nouveau défi ce week-end ?
                </p>
                <div class="flex gap-4 justify-center md:justify-start">
                    <a href="#" class="bg-white text-green-800 px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
                        Mon calendrier
                    </a>
                    
                    @if(auth()->user()->isClubManager())
                        <a href="{{ route('raids.index') }}" class="bg-orange-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-orange-700 transition">
                            Mes Raids
                        </a>
                        <a href="{{ route('raids.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                            Créer un Raid
                        </a>
                    @endif
                </div>
            @endauth

            @guest
                {{-- CAS 2 : VISITEUR --}}
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Course d'orientation & Raids
                </h1>
                <p class="text-xl mb-6 text-gray-200">
                    Découvrez les événements sportifs près de chez vous.
                </p>
                <div class="flex gap-4 justify-center md:justify-start">
                    <a href="{{ route('register') }}" class="bg-orange-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-orange-700 transition">
                        Nous rejoindre
                    </a>
                    <a href="{{ route('login') }}" class="border-2 border-white text-white px-6 py-3 rounded-lg font-bold hover:bg-white hover:text-green-800 transition">
                        Se connecter
                    </a>
                </div>
            @endguest
        </div>
    </div>

    {{-- === ZONE CONTENU === --}}
    <div class="container mx-auto px-6 py-12">

        {{-- SECTION 1 : LES RAIDS --}}
        <div class="flex justify-between items-end mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Prochains Raids</h2>
            <a href="#" class="text-green-700 hover:underline text-sm">Voir tout</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
            @forelse($raids as $raid)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition border border-gray-100">
                    
                    {{-- Image du Raid --}}
                    <div class="h-40 bg-gray-200 w-full object-cover relative">
                        @if($raid->raid_image)
                            <img src="{{ asset('images/' . $raid->raid_image) }}" 
                                 alt="{{ $raid->raid_name }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="flex items-center justify-center h-full text-gray-400">Pas d'image</div>
                        @endif
                        
                        <span class="absolute top-2 right-2 bg-white px-2 py-1 text-xs font-bold rounded text-green-800">
                            {{ $raid->raid_start->format('d/m/Y') }}
                        </span>
                    </div>
                    
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $raid->raid_name }}</h3>
                        <p class="text-gray-600 text-sm mb-4">
                            📍 {{ $raid->raid_address ?? 'Lieu à définir' }}
                        </p>
                        <a href="#" class="block text-center w-full border border-green-600 text-green-600 py-2 rounded hover:bg-green-50 transition">
                            Voir le détail
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-3">Aucun raid programmé pour l'instant.</p>
            @endforelse
        </div>

        {{-- SECTION 2 : LES COURSES (Races) --}}
        <div class="flex justify-between items-end mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Courses à venir</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($races as $race)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:border-green-500 transition relative">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-xs font-bold text-orange-600 uppercase tracking-wide">
                                {{ $race->race_difficulty }}
                            </span>
                            <h3 class="font-bold text-xl mt-1">{{ $race->race_name }}</h3>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-gray-800">{{ $race->race_start->format('H:i') }}</div>
                            <div class="text-xs text-gray-500">{{ $race->race_start->format('d M') }}</div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-gray-100 flex justify-between items-center">
                        <span class="text-sm text-gray-600">
                            {{ $race->race_min_participant }} - {{ $race->race_max_participant }} pers/équipe
                        </span>
                        
                        @auth
                            <button class="bg-black text-white px-4 py-2 rounded text-sm hover:bg-gray-800">
                                S'inscrire
                            </button>
                        @else
                            <span class="text-xs text-gray-400 italic">Connexion requise</span>
                        @endauth
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-3">Aucune course prévue.</p>
            @endforelse
        </div>

    </div>
@endsection