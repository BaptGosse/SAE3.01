@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    
    {{-- Page Header --}}
    <div class="mb-8 border-b border-gray-200 pb-4">
        <h1 class="text-3xl font-bold text-[#44843c]">Espace Organisateur</h1>
        <p class="text-gray-600 mt-2">Gérez ici les courses des raids dont vous êtes responsable.</p>
    </div>

    {{-- 
        Global Empty State
        Checks if the collection of raids passed from the controller is empty.
        This happens if the logged-in user is not assigned as an organizer to any raid yet.
    --}}
    @if($raids->isEmpty())
        <div class="bg-white p-12 rounded-lg shadow-sm text-center border border-gray-200">
            {{-- Icone Lucide: INBOX --}}
            <div class="flex justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-gray-300">
                    <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/>
                    <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800">Aucun raid assigné</h3>
            <p class="text-gray-500 mt-2">Vous n'avez pas encore été désigné comme responsable sur un raid.</p>
        </div>
    @else
        {{-- Main Grid: Iterates through every Raid the user manages --}}
        <div class="grid grid-cols-1 gap-8">
            @foreach($raids as $raid)
                <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
                    
                    {{-- Raid Header Section --}}
                    <div class="bg-gray-50 p-6 border-b border-gray-100 flex justify-between items-start">
                        <div class="flex items-center gap-4">
                            {{-- Image Handling: Displays raid image if exists, otherwise a default asset. 
                                 'onerror' is a JS fallback if the file is missing. --}}
                            <img src="{{ $raid->raid_image ? asset('images/raids/' . $raid->raid_image) : asset('images/default.jpg') }}" 
                                 class="w-16 h-16 rounded-lg object-cover shadow-sm"
                                 onerror="this.src='{{ asset('images/default.jpg') }}'">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">{{ $raid->raid_name }}</h2>
                                <div class="flex items-center gap-3 text-sm text-gray-500 mt-1">
                                    {{-- Icone Lucide: CALENDAR --}}
                                    <div class="flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                                            <line x1="16" x2="16" y1="2" y2="6"/>
                                            <line x1="8" x2="8" y1="2" y2="6"/>
                                            <line x1="3" x2="21" y1="10" y2="10"/>
                                        </svg>
                                        {{ $raid->raid_start->format('d/m/Y') }}
                                    </div>
                                    <span class="text-gray-300">•</span>
                                    {{-- Icone Lucide: MAP PIN --}}
                                    <div class="flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                            <circle cx="12" cy="10" r="3"/>
                                        </svg>
                                        {{ $raid->raid_address }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Races Management Section --}}
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-gray-700 uppercase tracking-wide text-sm">Courses configurées</h3>
                            
                            {{-- Action Button: Add a new Race to THIS specific Raid (passes raid_id) --}}
                            <a href="{{ route('race.create', ['raid_id' => $raid->raid_id]) }}"
                               class="bg-[#44843c] text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-[#2d5a27] transition flex items-center gap-2 shadow-sm">
                                {{-- Icone Lucide: FLAG --}}
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/>
                                    <line x1="4" x2="4" y1="22" y2="15"/>
                                </svg>
                                Ajouter une course
                            </a>
                        </div>

                        {{-- Nested Loop: Iterate through races belonging to the current raid --}}
                        @if($raid->races->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($raid->races as $race)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:border-orange-500 transition group relative bg-gray-50 flex flex-col justify-between">
                                        
                                        <div>
                                            <div class="flex justify-between items-start mb-2">
                                                <span class="text-xs font-bold text-orange-600 uppercase">{{ $race->race_difficulty }}</span>
                                                <span class="text-xs font-mono bg-white px-2 py-1 rounded border text-gray-600">{{ $race->teams->count() }} équipes</span>
                                            </div>
                                            <h4 class="font-bold text-gray-900 text-lg">{{ $race->race_name }}</h4>
                                            <p class="text-sm text-gray-500 mt-1 flex items-center gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <polyline points="12 6 12 12 16 14"/>
                                                </svg>
                                                Départ : {{ $race->race_start->format('H:i') }}
                                            </p>
                                        </div>

                                        {{-- Edit Action for specific Race --}}
                                        <div class="mt-4 pt-3 border-t border-gray-200 flex justify-end">
                                            <a href="{{ route('race.edit', $race->race_id) }}" 
                                               class="text-blue-600 hover:text-blue-800 text-sm font-bold flex items-center gap-1 transition">
                                                {{-- Icone Lucide: PENCIL --}}
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                                    <path d="m15 5 4 4"/>
                                                </svg>
                                                Modifier
                                            </a>
                                        </div>

                                    </div>
                                @endforeach
                            </div>
                        @else
                            {{-- Empty Races State: Raid exists but has no races configured yet --}}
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