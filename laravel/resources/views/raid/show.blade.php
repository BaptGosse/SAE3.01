@extends('layouts.app')

@section('content')

    <div class="relative h-[400px]">
        <img src="{{ $raid->raid_image ? asset('images/' . $raid->raid_image) : asset('images/default.jpg') }}" 
     class="w-full h-full object-cover"
     alt="{{ $raid->raid_name }}"
     onerror="this.onerror=null; this.src='{{ asset('images/default.jpg') }}';">
        <div class="absolute inset-0 bg-black/60"></div>

        <div class="absolute inset-0 flex items-center justify-center">
            <div class="text-center text-white px-6">
                <span class="bg-green-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-4 inline-block">
                    Raid
                </span>
                <h1 class="text-4xl md:text-6xl font-bold mb-4">{{ $raid->raid_name }}</h1>
                <div class="flex flex-col md:flex-row gap-4 md:gap-8 justify-center text-lg text-gray-200">
                    <p>📅 {{ $raid->raid_start->format('d F Y') }}</p>
                    <p>📍 {{ $raid->raid_address }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-6 py-12">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            {{-- COLONNE GAUCHE : Description & Infos --}}
            <div class="lg:col-span-2 space-y-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">À propos de l'événement</h2>
                    <p class="text-gray-600 leading-relaxed">
                        Bienvenue sur la page officielle du <strong>{{ $raid->raid_name }}</strong>. 
                        Cet événement est organisé par le club <em>{{ $raid->club->club_name ?? 'Club organisateur' }}</em>.
                        Préparez votre boussole et votre équipe pour une aventure inoubliable !
                    </p>
                </div>

                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Contact Organisateur</h3>
                    <ul class="text-gray-600 space-y-2">
                        <li>📧 {{ $raid->raid_contact_info }}</li>
                        @if($raid->raid_website)
                            <li>🌐 <a href="{{ $raid->raid_website }}" target="_blank" class="text-green-700 underline">Site web officiel</a></li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 h-fit">
                <h3 class="font-bold text-gray-900 mb-4">Informations clés</h3>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between border-b border-gray-200 pb-2">
                        <span class="text-gray-500">Début des inscriptions</span>
                        <span class="font-medium">{{ $raid->raid_start_insc->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-200 pb-2">
                        <span class="text-gray-500">Fin des inscriptions</span>
                        <span class="font-medium text-red-600">{{ $raid->raid_end_insc->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-16">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 border-l-4 border-green-600 pl-4">
                Les Épreuves (Courses)
            </h2>

            @if($raid->races->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($raid->races as $race)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:border-green-500 transition relative group">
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
                                <p>👥 Équipe de {{ $race->race_min_participant }} à {{ $race->race_max_participant }}</p>
                                <p>🎂 Age min: {{ $race->race_min_age }} ans</p>
                                <p>💰 Tarif: {{ $race->race_licprice }} €</p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-gray-100">
                                @auth
                                    <button class="w-full bg-black text-white py-2 rounded font-bold hover:bg-gray-800 transition">
                                        S'inscrire à cette course
                                    </button>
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