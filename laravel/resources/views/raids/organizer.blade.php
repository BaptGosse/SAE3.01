@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    
    <div class="mb-8 border-b border-gray-200 pb-4">
        <h1 class="text-3xl font-bold text-[#44843c]">Espace Organisateur</h1>
        <p class="text-gray-600 mt-2">Gérez ici les épreuves (courses) des raids dont vous êtes responsable.</p>
    </div>

    @if($raids->isEmpty())
        <div class="bg-white p-12 rounded-lg shadow-sm text-center border border-gray-200">
            <div class="text-5xl mb-4">📭</div>
            <h3 class="text-xl font-bold text-gray-800">Aucun raid assigné</h3>
            <p class="text-gray-500 mt-2">Vous n'avez pas encore été désigné comme responsable sur un raid.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-8">
            @foreach($raids as $raid)
                <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
                    
                    {{-- En-tête du Raid --}}
                    <div class="bg-gray-50 p-6 border-b border-gray-100 flex justify-between items-start">
                        <div class="flex items-center gap-4">
                            <img src="{{ $raid->raid_image ? asset('images/raids/' . $raid->raid_image) : asset('images/default.jpg') }}" 
                                 class="w-16 h-16 rounded-lg object-cover shadow-sm"
                                 onerror="this.src='{{ asset('images/default.jpg') }}'">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">{{ $raid->raid_name }}</h2>
                                <p class="text-sm text-gray-500">
                                    📅 {{ $raid->raid_start->format('d/m/Y') }} • 📍 {{ $raid->raid_address }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Section Courses --}}
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-gray-700 uppercase tracking-wide text-sm">Courses configurées</h3>
                            
                            {{-- BOUTON CRÉER UNE COURSE --}}
                            <a href="{{ route('race.create', ['raid_id' => $raid->raid_id]) }}" 
                               class="bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-orange-700 transition flex items-center gap-2">
                                ⛳ Ajouter une épreuve
                            </a>
                        </div>

                        @if($raid->races->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($raid->races as $race)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:border-orange-500 transition group relative bg-gray-50 flex flex-col justify-between">
                                        
                                        <div>
                                            <div class="flex justify-between items-start mb-2">
                                                <span class="text-xs font-bold text-orange-600 uppercase">{{ $race->race_difficulty }}</span>
                                                <span class="text-xs font-mono bg-white px-2 py-1 rounded border">{{ $race->teams->count() }} équipes</span>
                                            </div>
                                            <h4 class="font-bold text-gray-900 text-lg">{{ $race->race_name }}</h4>
                                            <p class="text-sm text-gray-500 mt-1">Départ : {{ $race->race_start->format('H:i') }}</p>
                                        </div>

                                        {{-- AJOUT ICI : Bouton Modifier --}}
                                        <div class="mt-4 pt-3 border-t border-gray-200 flex justify-end">
                                            <a href="{{ route('race.edit', $race->race_id) }}" 
                                               class="text-blue-600 hover:text-blue-800 text-sm font-bold flex items-center gap-1 transition">
                                                ✏️ Modifier
                                            </a>
                                        </div>

                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                                <p class="text-gray-400 italic text-sm">Aucune course créée pour ce raid.</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection