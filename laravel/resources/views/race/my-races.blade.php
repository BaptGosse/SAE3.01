@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Mes courses</h1>
            <p class="mt-2 text-gray-600">Gérez vos courses, validez les équipes et distribuez les dossards</p>
        </div>

        @if($racesWithStats->isEmpty())
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="mt-2 text-lg font-medium text-gray-900">Aucune course</h3>
                <p class="mt-1 text-gray-500">Vous n'avez pas encore de course à gérer.</p>
            </div>
        @else
            <!-- Races Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($racesWithStats as $data)
                    @php
                        $race = $data['race'];
                        $isPast = $race->race_end < now();
                        $isToday = $race->race_start->isToday();
                    @endphp
                    
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition overflow-hidden">
                        <!-- Race Header -->
                        <div class="bg-[#44843c] px-6 py-4">
                            <h2 class="text-xl font-bold text-white truncate">{{ $race->race_name }}</h2>
                            <p class="text-white/80 text-sm mt-1">{{ $race->raid->raid_name }}</p>
                        </div>

                        <!-- Race Info -->
                        <div class="px-6 py-4 space-y-3">
                            <!-- Date -->
                            <div class="flex items-center gap-2 text-gray-700">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm">
                                    {{ $race->race_start->format('d/m/Y') }}
                                    @if($isToday)
                                        <span class="ml-2 px-2 py-0.5 bg-red-100 text-red-800 text-xs font-medium rounded">Aujourd'hui</span>
                                    @elseif($isPast)
                                        <span class="ml-2 px-2 py-0.5 bg-gray-100 text-gray-600 text-xs font-medium rounded">Terminée</span>
                                    @endif
                                </span>
                            </div>

                            <!-- Teams Count -->
                            <div class="flex items-center gap-2 text-gray-700">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <span class="text-sm">{{ $data['total_teams'] }} équipe(s) inscrite(s)</span>
                            </div>

                            <!-- Progress Stats -->
                            <div class="pt-2 space-y-2">
                                <!-- Dossards générés -->
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">Dossards générés</span>
                                    @if($data['has_bibs_generated'])
                                        <span class="text-green-600 font-medium flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Oui
                                        </span>
                                    @else
                                        <span class="text-gray-400">Non</span>
                                    @endif
                                </div>

                                <!-- Équipes validées -->
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">Équipes validées</span>
                                    <span class="font-medium {{ $data['validated_teams'] > 0 ? 'text-green-600' : 'text-gray-400' }}">
                                        {{ $data['validated_teams'] }} / {{ $data['total_teams'] }}
                                    </span>
                                </div>

                                <!-- Dossards distribués -->
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">Dossards distribués</span>
                                    <span class="font-medium {{ $data['distributed_bibs'] > 0 ? 'text-green-600' : 'text-gray-400' }}">
                                        {{ $data['distributed_bibs'] }} / {{ $data['total_teams'] }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 space-y-2">
                            <a href="{{ route('race.validation', $race->race_id) }}" 
                               class="block w-full text-center bg-[#44843c] text-white px-4 py-2 rounded-md font-medium hover:bg-[#3a6f33] transition">
                                Vérification & Dossards
                            </a>
                            
                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('race.day-validation', $race->race_id) }}" 
                                   class="block text-center bg-white text-gray-700 px-3 py-2 rounded-md text-sm font-medium border border-gray-300 hover:bg-gray-50 transition">
                                    Validation jour J
                                </a>
                                
                                <a href="{{ route('race.bib-distribution', $race->race_id) }}" 
                                   class="block text-center bg-white text-gray-700 px-3 py-2 rounded-md text-sm font-medium border border-gray-300 hover:bg-gray-50 transition">
                                    Distribution
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection