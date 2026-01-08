@extends('layouts.app')

@section('content')

    <div class="relative bg-green-800 text-white overflow-hidden">
        <img src="{{ $raid->raid_image ? asset('images/raids/' . $raid->raid_image) : asset('images/orientation.gif') }}"
             alt="{{ $raid->raid_name }}"
             class="absolute inset-0 w-full h-full object-cover"
             onerror="this.src='{{ asset('images/orientation.gif') }}'">
        <div class="absolute inset-0 bg-black/50"></div>

        <div class="relative container mx-auto px-6 py-16 text-center md:text-left z-10">
            <span class="inline-block bg-orange-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-4">
                Raid
            </span>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                {{ $raid->raid_name }}
            </h1>
            <p class="text-xl mb-6 text-gray-200 flex flex-col md:flex-row gap-6 justify-center md:justify-start">
                <span class="flex items-center gap-2">📅 {{ $raid->raid_start->format('d/m/Y') }}</span>
                <span class="flex items-center gap-2">📍 {{ $raid->raid_address ?? 'Lieu à définir' }}</span>
            </p>

            <div class="flex gap-4 justify-center md:justify-start">
                @if($raid->club->club_website)
                    <a href="{{ $raid->club->club_website }}" target="_blank" class="bg-white text-green-800 px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
                        Site officiel
                    </a>
                @endif

                <a href="#epreuves" class="border-2 border-white text-white px-6 py-3 rounded-lg font-bold hover:bg-white hover:text-green-800 transition">
                    Voir les courses
                </a>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('raids.stats', $raid->raid_id) }}"
                           class="bg-gray-900 text-white border-2 border-gray-900 px-6 py-3 rounded-lg font-bold hover:bg-gray-700 hover:border-gray-700 transition shadow-lg flex items-center gap-2">
                            📊 Stats
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 py-12">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            <div class="lg:col-span-2 space-y-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">À propos</h2>
                    <p class="text-gray-600 leading-relaxed">
                        Bienvenue sur la page officielle du <strong>{{ $raid->raid_name }}</strong>.
                        Organisé par <em>{{ $raid->club->club_name ?? 'Club organisateur' }}</em>.
                    </p>
                </div>
            </div>

            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 h-fit">
                <h3 class="font-bold text-gray-900 mb-4">Informations</h3>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between border-b border-gray-200 pb-2">
                        <span class="text-gray-500">Inscriptions du</span>
                        <span class="font-medium text-red-600">{{ $raid->raid_start_insc->format('d/m/Y') }}</span>
                        <span class="text-gray-500"> jusqu'au</span>
                        <span class="font-medium text-red-600">{{ $raid->raid_end_insc->format('d/m/Y') }}</span>
                    </div>
                    <div class="text-gray-500 italic text-xs">
                        Contact : {{ $raid->club->club_contact_info ?? 'Non renseigné' }}
                    </div>
                </div>
            </div>
        </div>

        <div id="epreuves" class="mt-16">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 border-l-4 border-green-600 pl-4">
                Les Épreuves
            </h2>

            @if($raid->races->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($raid->races as $race)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:border-green-500 transition relative group flex flex-col justify-between h-full">

                            <div>
                                <div class="flex justify-between items-start">
                                    <div>
                                        <span class="text-xs font-bold text-orange-600 uppercase tracking-wide">
                                            {{ $race->race_difficulty }}
                                        </span>
                                        <h3 class="font-bold text-xl mt-1 group-hover:text-green-700 transition">
                                            {{ $race->race_name }}
                                        </h3>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-2xl font-bold text-gray-800">{{ $race->race_start->format('H:i') }}</div>
                                    </div>
                                </div>

                                <div class="mt-4 text-sm text-gray-600 space-y-1">
                                    <p>👥 Équipe : {{ $race->race_min_participant }} - {{ $race->race_max_participant }} pers.</p>
                                    <p>💰 Tarif : {{ $race->race_licprice }} €</p>
                                    <p>🎂 Age min : {{ $race->race_min_age }} ans</p>
                                </div>

                                {{-- Avertissement si déjà participant --}}
                                @auth
                                    @if(isset($userParticipations[$race->race_id]) && $userParticipations[$race->race_id])
                                        <div class="mt-4 bg-orange-50 border border-orange-300 rounded-lg p-3">
                                            <div class="flex items-start gap-2">
                                                <svg class="w-4 h-4 text-orange-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                </svg>
                                                <div class="flex-1">
                                                    <p class="text-xs font-bold text-orange-800 mb-1">⚠️ Déjà inscrit</p>
                                                    <p class="text-xs text-orange-700">
                                                        Vous participez déjà à cette course. Vous pouvez créer une équipe en tant que responsable uniquement.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endauth

                                @php
                                    $inscrits = $race->teams->count();
                                    $max = $race->race_max_team;

                                    $hasLimit = ($max !== null && $max > 0);

                                    $isFull = $hasLimit && ($inscrits >= $max);
                                    $pourcentage = $hasLimit ? ($inscrits / $max) * 100 : 0;
                                @endphp

                                <div class="mt-4">
                                    <div class="flex justify-between text-xs font-bold mb-1">
                                        <span class="{{ $isFull ? 'text-red-600' : 'text-gray-600' }}">
                                            {{ $isFull ? 'COMPLET' : 'Inscriptions' }}
                                        </span>

                                        <span class="text-gray-800">
                                            @if($hasLimit)
                                                {{ $inscrits }} / {{ $max }} équipes
                                            @else
                                                {{ $inscrits }} équipe{{ $inscrits > 1 ? 's' : '' }}
                                            @endif
                                        </span>
                                    </div>
                                    @if($hasLimit)
                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                            <div class="h-2.5 rounded-full {{ $isFull ? 'bg-red-600' : 'bg-green-600' }}" style="width: {{ min($pourcentage, 100) }}%"></div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-6 pt-4 border-t border-gray-100">
                                @auth
                                    @if($isFull)
                                        <button disabled class="w-full bg-gray-300 text-gray-500 py-2 rounded font-bold cursor-not-allowed">
                                            Complet
                                        </button>
                                    @else
                                        <a href="{{ route('race.signup', $race->race_id) }}"
                                           class="block w-full text-center bg-black text-white py-2 rounded font-bold hover:bg-gray-800 transition">
                                            S'inscrire
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="block w-full text-center text-gray-500 italic text-sm hover:underline">
                                        Connectez-vous pour participer
                                    </a>
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-orange-50 border-l-4 border-orange-500 p-4 text-orange-700">
                    Aucune course n'est encore configurée pour ce raid.
                </div>
            @endif
        </div>
    </div>
@endsection
