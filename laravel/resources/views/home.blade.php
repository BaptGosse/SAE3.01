@extends('layouts.app')

@section('content')

    {{-- 
        HERO SECTION 
        Main visual banner with a video/GIF background and an overlay for readability.
    --}}
    <div class="relative bg-green-800 text-white overflow-hidden">
        <img src="{{ asset('images/orientation.gif') }}"
         alt="Animation course d'orientation"
         class="absolute inset-0 w-full h-full object-cover">
         {{-- Dark overlay to ensure text contrast over the background image --}}
         <div class="absolute inset-0 bg-black/50"></div>

        <div class="relative container mx-auto px-6 py-16 text-center md:text-left z-10">
            
            {{-- 
                AUTHENTICATION LOGIC
                @auth: Only rendered if the user is currently logged in.
            --}}
            @auth
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Bonjour {{ auth()->user()->user_firstname }} !
                </h1>
                <p class="text-xl mb-6 text-gray-200">
                    Prêt à relever un nouveau défi ce week-end ?
                </p>
                <div class="flex gap-4 justify-center md:justify-start">

                    {{-- Role Check: Only Club Managers see these specific administrative buttons --}}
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

            {{-- 
                GUEST LOGIC
                @guest: Only rendered if the user is NOT logged in (visitor).
            --}}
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

            <div class="py-10 border-b border-gray-100">
                <div class="container mx-auto px-6 text-center max-w-4xl">
                    <h2 class="text-2xl md:text-3xl font-bold text-white-800 mb-3">
                        Votre portail dédié aux <span class="text-green-700">Sports Nature</span>
                    </h2>
                    <p class="text-lg text-white-600 leading-relaxed">
                        Bienvenue sur la plateforme officielle d'inscription. Que vous soyez un orienteur débutant ou un raideur confirmé, trouvez facilement votre prochaine course.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- 
        FILTER SECTION
        Standard GET form. When submitted, the URL parameters (location, min_age) 
        are sent to the 'home' route to filter the results in the controller.
    --}}
    <div class="bg-gray-100 border-b border-gray-200 py-6">
        <div class="container mx-auto px-6">
            <form method="GET" action="{{ route('home') }}" class="flex flex-col md:flex-row gap-4 items-end">
                <div class="flex-1 w-full">
                    <label for="location" class="block text-sm font-bold text-gray-700 mb-1">Où (Ville, Lieu)</label>
                    {{-- value="{{ request('location') }}": Preserves the user's input after form submission --}}
                    <input type="text" name="location" id="location" value="{{ request('location') }}" placeholder="Ex: Caen, Clécy..." class="w-full border-gray-300 rounded-md shadow-sm p-2 focus:border-green-500 focus:ring focus:ring-green-200">
                </div>
                <div class="w-full md:w-48">
                    <label for="min_age" class="block text-sm font-bold text-gray-700 mb-1">Âge minimum</label>
                    <select name="min_age" id="min_age" class="w-full border-gray-300 rounded-md shadow-sm p-2 focus:border-green-500 focus:ring focus:ring-green-200">
                        <option value="">Tous les âges</option>
                        {{-- Ternary operator to mark the correct option as 'selected' based on current request --}}
                        <option value="12" {{ request('min_age') == '12' ? 'selected' : '' }}>12 ans et +</option>
                        <option value="14" {{ request('min_age') == '14' ? 'selected' : '' }}>14 ans et +</option>
                        <option value="16" {{ request('min_age') == '16' ? 'selected' : '' }}>16 ans et +</option>
                        <option value="18" {{ request('min_age') == '18' ? 'selected' : '' }}>18 ans et + </option>
                        <option value="21" {{ request('min_age') == '21' ? 'selected' : '' }}>21 ans et +</option>
                    </select>
                </div>
                <button type="submit" class="bg-gray-800 text-white px-6 py-2.5 rounded-md font-bold hover:bg-black transition w-full md:w-auto">
                    Filtrer
                </button>
                {{-- Reset Link: Only shown if filters are currently active --}}
                @if(request()->has('location') || request()->has('min_age'))
                    <a href="{{ route('home') }}" class="text-gray-500 underline text-sm pb-3 hover:text-gray-800">Réinitialiser</a>
                @endif
            </form>
        </div>
    </div>

    {{-- RAIDS GRID SECTION --}}
    <div class="container mx-auto px-6 py-12">
        <div class="flex justify-between items-end mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Prochains Raids</h2>
        </div>

        {{-- Container ID used for AJAX appending if needed --}}
        <div id="raids-container" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            @foreach($raids as $raid)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition border border-gray-100">
                    <div class="h-40 bg-gray-200 w-full object-cover relative">
                        {{-- 
                             Image Handling:
                             1. Checks if 'raid_image' exists in DB.
                             2. If yes, constructs path. If no, uses 'default.jpg'.
                             3. 'onerror' JS fallback: If the linked image fails to load, swaps it with 'default.jpg'.
                        --}}
                        <img src="{{ $raid->raid_image ? asset('images/raids/' . $raid->raid_image) : asset('images/default.jpg') }}"
                             alt="{{ $raid->raid_name }}"
                             class="w-full h-full object-cover"
                             onerror="this.src='{{ asset('images/default.jpg') }}'">
                        
                        {{-- Date Badge --}}
                        <span class="absolute top-2 right-2 bg-white px-2 py-1 text-xs font-bold rounded text-green-800">
                            {{ $raid->raid_start->format('d/m/Y') }}
                        </span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $raid->raid_name }}</h3>
                        <p class="text-gray-600 text-sm mb-4">📍 {{ $raid->raid_address ?? 'Lieu à définir' }}</p>

                        <a href="{{ route('raid.show', $raid->raid_id) }}"
                        class="block text-center w-full border border-green-600 text-green-600 py-2 rounded hover:bg-green-50 transition">
                            Voir le détail
                        </a>
                        
                        {{-- Admin Shortcut: View Statistics (Only visible to Admins) --}}
                        @auth
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('raids.stats', $raid->raid_id) }}"
                                class="block mt-2 text-center w-full bg-gray-900 text-white py-2 rounded hover:bg-gray-700 transition flex items-center justify-center gap-2 text-sm font-bold">
                                    📊 Admin Stats
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>

        {{-- 
            PAGINATION BUTTON 
            Only displays if there are more pages available ($raids->hasMorePages()).
            Uses data attributes to store state (current page, url) for the 'home.js' script.
        --}}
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
    </div>

    {{-- Load specific JS for home page interactions (pagination, etc.) --}}
    @vite(['resources/js/home.js'])

@endsection