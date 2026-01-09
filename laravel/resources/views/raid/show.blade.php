@extends('layouts.app')

@section('content')
    <script src="https://unpkg.com/lucide@latest"></script>

    {{-- HERO SECTION --}}
    <div class="relative bg-green-800 text-white overflow-hidden">
        {{-- Background Image with fallback --}}
        <img src="{{ $raid->raid_image ? asset('images/raids/' . $raid->raid_image) : asset('images/orientation.gif') }}"
             alt="{{ $raid->raid_name }}"
             class="absolute inset-0 w-full h-full object-cover"
             onerror="this.src='{{ asset('images/orientation.gif') }}'">
        <div class="absolute inset-0 bg-black/50"></div> {{-- Dark overlay for text readability --}}

        <div class="relative container mx-auto px-6 py-16 text-center md:text-left z-10">
            {{-- Tags: Type & Count of races --}}
            <div class="flex flex-col md:flex-row md:items-center gap-3 mb-4">
                <span class="inline-block bg-orange-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                    Raid
                </span>
                <span class="inline-block bg-white text-gray-800 text-xs font-bold px-3 py-1 rounded-full">
                    {{ $raid->races->count() }} course{{ $raid->races->count() > 1 ? 's' : '' }}
                </span>
            </div>
            
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                {{ $raid->raid_name }}
            </h1>
            
            {{-- Date & Location --}}
            <p class="text-xl mb-6 text-gray-200 flex flex-col md:flex-row gap-6 justify-center md:justify-start">
                <span class="flex items-center gap-2">📅 Du {{ $raid->raid_start->format('d/m/Y') }} au {{ $raid->raid_end->format('d/m/Y') }}</span>
                <span class="flex items-center gap-2">📍 {{ $raid->raid_address ?? 'Lieu à définir' }}</span>
            </p>

            {{-- Action Buttons --}}
            <div class="flex gap-4 justify-center md:justify-start">
                @if($raid->club->club_website)
                    <a href="{{ $raid->club->club_website }}" target="_blank" class="bg-white text-green-800 px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
                        Site officiel
                    </a>
                @endif

                <a href="#epreuves" class="border-2 border-white text-white px-6 py-3 rounded-lg font-bold hover:bg-white hover:text-green-800 transition">
                    Voir les courses
                </a>

                {{-- Admin Stats Button (Only visible to logged-in Admins) --}}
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

    {{-- CONTENT SECTION --}}
    <div class="container mx-auto px-6 py-12">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            {{-- Description --}}
            <div class="lg:col-span-2 space-y-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">À propos</h2>
                    <p class="text-gray-600 leading-relaxed">
                        Bienvenue sur la page officielle du <strong>{{ $raid->raid_name }}</strong>.
                        Organisé par <em>{{ $raid->club->club_name ?? 'Club organisateur' }}</em>.
                    </p>
                </div>
            </div>

            {{-- Sidebar: Registration Dates & Contact --}}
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

        {{-- RACES SECTION (Anchor #epreuves) --}}
        <div id="epreuves" class="mt-16">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 border-l-4 border-green-600 pl-4">
                Les Courses
            </h2>

            @if($raid->races->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($raid->races as $race)
                        <div class="bg-white rounded-xl shadow-md border border-gray-200 hover:shadow-xl transition relative group flex flex-col justify-between h-full overflow-hidden">

                            <div class="p-6 flex flex-col flex-1">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="text-xs font-bold text-white bg-orange-600 px-2 py-1 rounded uppercase tracking-wide">
                                        {{ $race->race_difficulty }}
                                    </span>
                                    <div class="text-right">
                                        <div class="text-xs text-gray-600 mb-1">📅 {{ $race->race_start->format('d/m/Y') }}</div>
                                        <span class="text-2xl font-bold text-gray-800">{{ $race->race_start->format('H:i') }}</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3 mb-3">
                                    <div class="bg-[#E8F5E9] border-l-4 border-[#44843C] p-3 rounded">
                                        <p class="text-xs font-bold text-[#2D5C28] uppercase tracking-wide mb-1">Course :</p>
                                        <h3 class="font-bold text-sm text-gray-900 group-hover:text-[#44843C] transition break-words">
                                            {{ $race->race_name }}
                                        </h3>
                                    </div>

                                    <div class="bg-[#FFF3E0] border-l-4 border-[#FF9800] p-3 rounded">
                                        <p class="text-xs font-bold text-[#E65100] uppercase tracking-wide mb-1">Raid :</p>
                                        <h4 class="font-semibold text-sm text-gray-800 break-words">
                                            {{ $raid->raid_name }}
                                        </h4>
                                    </div>
                                </div>

                                <p class="text-xs text-gray-500 mb-4">📍 {{ $race->race_address ?? $raid->raid_address }}</p>

                                <div class="bg-gray-50 rounded-lg p-4 space-y-2 text-sm mb-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600 flex items-center gap-1">
                                            <i data-lucide="users" class="w-4 h-4"></i>
                                            Équipe
                                        </span>
                                        <span class="font-bold text-gray-900">{{ $race->race_min_participant }} - {{ $race->race_max_participant }} pers.</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600 flex items-center gap-1">
                                            <i data-lucide="euro" class="w-4 h-4"></i>
                                            Tarif
                                        </span>
                                        <span class="font-bold text-green-700">{{ $race->race_licprice }} €</span>
                                    </div>

                                    <div class="border-t border-gray-200 pt-2 mt-2">
                                        <div class="flex justify-between items-center mb-2">
                                            <span class="text-gray-600 flex items-center gap-1">
                                                <i data-lucide="baby" class="w-4 h-4"></i>
                                                Âge minimum
                                            </span>
                                            <span class="font-bold text-gray-900">{{ $race->race_min_age }} ans</span>
                                        </div>

                                        @if($race->race_limit_age)
                                            <div class="flex justify-between items-center mb-2">
                                                <span class="text-gray-600 flex items-center gap-1">
                                                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                                    Âge limite
                                                </span>
                                                <span class="font-bold text-orange-600">{{ $race->race_limit_age }} ans</span>
                                            </div>
                                        @endif

                                        @if($race->race_major_age)
                                            <div class="flex justify-between items-center">
                                                <span class="text-gray-600 flex items-center gap-1">
                                                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                                                    Âge majorité
                                                </span>
                                                <span class="font-bold text-[#44843C]">{{ $race->race_major_age }} ans</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if($race->race_min_age < 18 && ($race->race_limit_age || $race->race_major_age))
                                    <div class="bg-blue-50 border-l-4 border-blue-500 p-3 mb-4 rounded text-xs">
                                        <p class="font-bold text-blue-900 mb-2 flex items-center gap-1">
                                            <i data-lucide="info" class="w-3 h-3"></i>
                                            Règles d'âge
                                        </p>
                                        <ul class="text-blue-800 space-y-1 list-disc list-inside">
                                            @if($race->race_limit_age)
                                                <li><strong>{{ $race->race_min_age }}-{{ $race->race_limit_age }} ans :</strong> Un majeur obligatoire dans l'équipe</li>
                                                @if($race->race_major_age)
                                                    <li><strong>{{ $race->race_limit_age }}-{{ $race->race_major_age }} ans :</strong> Majeur non obligatoire si licencié</li>
                                                    <li><strong>{{ $race->race_major_age }}+ ans :</strong> Participation libre</li>
                                                @endif
                                            @elseif($race->race_major_age)
                                                <li><strong>{{ $race->race_major_age }}+ ans :</strong> Participation libre</li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif

                                {{-- User Warning: Already Participating --}}
                                @auth
                                    @if(isset($userParticipations[$race->race_id]) && $userParticipations[$race->race_id])
                                        <div class="bg-orange-50 border border-orange-300 rounded-lg p-3 mb-4">
                                            <div class="flex items-start gap-2">
                                                <i data-lucide="alert-triangle" class="w-4 h-4 text-orange-600 mt-0.5 flex-shrink-0"></i>
                                                <div class="flex-1">
                                                    <p class="text-xs font-bold text-orange-800 mb-1">Déjà inscrit</p>
                                                    <p class="text-xs text-orange-700">
                                                        Vous participez déjà à cette course. Vous pouvez créer une équipe en tant que responsable uniquement.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endauth

                                {{-- Capacity Logic Calculation --}}
                                @php
                                    $inscrits = $race->teams->count();
                                    $max = $race->race_max_team;
                                    $hasLimit = ($max !== null && $max > 0);
                                    $isFull = $hasLimit && ($inscrits >= $max);
                                    $pourcentage = $hasLimit ? ($inscrits / $max) * 100 : 0;
                                @endphp

                                <div class="mt-auto">
                                    <div class="flex justify-between text-xs font-bold mb-2">
                                        <span class="{{ $isFull ? 'text-red-600' : 'text-gray-600' }}">
                                            {{ $isFull ? '🔴 COMPLET' : '🟢 Places disponibles' }}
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
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="h-2 rounded-full {{ $isFull ? 'bg-red-600' : 'bg-green-600' }}" style="width: {{ min($pourcentage, 100) }}%"></div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="px-6 pb-6 pt-4 border-t border-gray-100">
                                @auth
                                    @if($isFull)
                                        <button disabled class="w-full bg-gray-300 text-gray-500 py-2 rounded font-bold cursor-not-allowed">
                                            Complet
                                        </button>
                                    @else
                                        {{-- Link to Team Creation Form --}}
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
                {{-- Empty State --}}
                <div class="bg-orange-50 border-l-4 border-orange-500 p-4 text-orange-700">
                    Aucune course n'est encore configurée pour ce raid.
                </div>
            @endif
        </div>
    </div>

    <script>
        // Initializing Lucide Icons
        lucide.createIcons();
    </script>
@endsection