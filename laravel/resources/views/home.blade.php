@extends('layouts.app')

@section('content')

    <div class="relative bg-green-800 text-white overflow-hidden">
        <img src="{{ asset('images/orientation.gif') }}"
         alt="Animation course d'orientation" 
         class="absolute inset-0 w-full h-full object-cover">
         <div class="absolute inset-0 bg-black/50"></div>
        
        <div class="relative container mx-auto px-6 py-16 text-center md:text-left z-10">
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
            <div class=" py-10 border-b border-gray-100">
        <div class="container mx-auto px-6 text-center max-w-4xl">
            <h2 class="text-2xl md:text-3xl font-bold text-white-800 mb-3">
                Votre portail dédié aux <span class="text-green-700">Sports Nature</span>
            </h2>
            <p class="text-lg text-white-600 leading-relaxed">
                Bienvenue sur la plateforme officielle d'inscription. Que vous soyez un orienteur débutant ou un raideur confirmé, trouvez facilement votre prochaine épreuve. 
                Consultez le calendrier, constituez votre équipe et <span class="font-semibold text-white-800">inscrivez-vous en quelques clics</span> aux Raids et Courses d'Orientation de la région.
            </p>
        </div>
    </div>
        </div>
    </div>

    <div class="bg-gray-100 border-b border-gray-200 py-6">
        <div class="container mx-auto px-6">
            <form method="GET" action="{{ route('home') }}" class="flex flex-col md:flex-row gap-4 items-end">
                
                <div class="flex-1 w-full">
                    <label for="location" class="block text-sm font-bold text-gray-700 mb-1">Où (Ville, Lieu)</label>
                    <input type="text" name="location" id="location" 
                           value="{{ request('location') }}" 
                           placeholder="Ex: Caen, Clécy..."
                           class="w-full border-gray-300 rounded-md shadow-sm p-2 focus:border-green-500 focus:ring focus:ring-green-200">
                </div>

                <div class="w-full md:w-1/4">
                    <label for="difficulty" class="block text-sm font-bold text-gray-700 mb-1">Difficulté</label>
                    <select name="difficulty" id="difficulty" 
                            class="w-full border-gray-300 rounded-md shadow-sm p-2 bg-white focus:border-green-500 focus:ring focus:ring-green-200">
                        <option value="">Toutes</option>
                        <option value="Facile" {{ request('difficulty') == 'Facile' ? 'selected' : '' }}>Facile</option>
                        <option value="Moyen" {{ request('difficulty') == 'Moyen' ? 'selected' : '' }}>Moyen</option>
                        <option value="Difficile" {{ request('difficulty') == 'Difficile' ? 'selected' : '' }}>Difficile</option>
                        <option value="Expert" {{ request('difficulty') == 'Expert' ? 'selected' : '' }}>Expert</option>
                        <option value="Élevée" {{ request('difficulty') == 'Élevée' ? 'selected' : '' }}>Élevée</option>
                    </select>
                </div>

                <button type="submit" class="bg-gray-800 text-white px-6 py-2.5 rounded-md font-bold hover:bg-black transition w-full md:w-auto">
                    Filtrer
                </button>
                @if(request()->has('location') || request()->has('difficulty'))
                    <a href="{{ route('home') }}" class="text-gray-500 underline text-sm pb-3 hover:text-gray-800">
                        Réinitialiser
                    </a>
                @endif
            </form>
        </div>
    </div>

    <div class="container mx-auto px-6 py-12">
        
        <div class="flex justify-between items-end mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Prochains Raids</h2>
        </div>

        <div id="raids-container" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            @foreach($raids as $raid)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition border border-gray-100">
                    <div class="h-40 bg-gray-200 w-full object-cover relative">
                        <img src="{{ $raid->raid_image ? asset('images/' . $raid->raid_image) : asset('images/default.jpg') }}" 
                             alt="{{ $raid->raid_name }}" 
                             class="w-full h-full object-cover"
                             onerror="this.src='{{ asset('images/default.jpg') }}'">
                        <span class="absolute top-2 right-2 bg-white px-2 py-1 text-xs font-bold rounded text-green-800">
                            {{ $raid->raid_start->format('d/m/Y') }}
                        </span>
                    </div>
                    
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $raid->raid_name }}</h3>
                        <p class="text-gray-600 text-sm mb-4">
                            📍 {{ $raid->raid_address ?? 'Lieu à définir' }}
                        </p>
                        <a href="{{ route('raid.show', $raid->raid_id) }}" 
                            class="block text-center w-full border border-green-600 text-green-600 py-2 rounded hover:bg-green-50 transition">
                                Voir le détail
                            </a>
                    </div>
                </div>
            @endforeach
        </div>

        @if($raids->hasMorePages())
            <div class="flex justify-center mb-16">
                <button onclick="loadMore('raids')" id="btn-raids" 
                        data-page="2" 
                        data-url="{{ route('home') }}"
                        class="border border-green-700 text-green-700 px-6 py-2 rounded-full font-bold hover:bg-green-50 transition">
                    Voir plus de raids
                </button>
            </div>
        @endif


        <div class="flex justify-between items-end mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Courses à venir</h2>
        </div>

        <div id="races-container" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($races as $race)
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
                            <a href="{{ route('race.signup', $race->race_id) }}" class="bg-black text-white px-4 py-2 rounded text-sm hover:bg-gray-800 inline-block">
                                S'inscrire
                            </a>
                        @else
                            <span class="text-xs text-gray-400 italic">Connexion requise</span>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>

        @if($races->hasMorePages())
            <div class="flex justify-center mt-8">
                <button onclick="loadMore('races')" id="btn-races" 
                        data-page="2" 
                        data-url="{{ route('home') }}"
                        class="border border-gray-800 text-gray-800 px-6 py-2 rounded-full font-bold hover:bg-gray-100 transition">
                    Voir plus de courses
                </button>
            </div>
        @endif

    </div>

    @vite(['resources/js/home.js'])

@endsection