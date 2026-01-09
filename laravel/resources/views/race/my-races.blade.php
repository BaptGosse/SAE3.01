@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
<<<<<<< HEAD
            <h1 class="text-3xl font-bold text-gray-900">Mes Courses</h1>
            <p class="mt-2 text-gray-600">Gérez vos courses, validez les équipes et gérez les résultats.</p>
        </div>

        @if($groupedByRaid->isEmpty())
        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="mx-auto text-gray-400 mb-4">
                <rect width="18" height="18" x="3" y="3" rx="2" />
                <path d="M7 7h10" />
                <path d="M7 12h10" />
                <path d="M7 17h10" />
            </svg>
            <p class="text-gray-500 text-lg">Aucune course n'est assignée à votre compte.</p>
        </div>
        @else
        @foreach($groupedByRaid as $raidId => $racesInRaid)
        @php
        $raid = $racesInRaid->first()['race']->raid;
        @endphp

        <div class="mb-12 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 border-b border-gray-200 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-[#44843C] rounded-lg text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-send-icon lucide-send">
                            <path
                                d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z" />
                            <path d="m21.854 2.147-10.94 10.939" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 uppercase tracking-wide"> Raid : {{ $raid->raid_name}}</h2>
                        <p class="text-sm text-gray-500"> Lieu du raid : {{ $raid->raid_address ?? 'Lieu non défini' }}
                        </p>
                    </div>
                </div>
                <span class="bg-gray-200 text-gray-700 text-xs font-bold px-3 py-1 rounded-full uppercase">{{ $racesInRaid->count() }} course(s)</span>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($racesInRaid as $data)
                @php
                $race = $data['race'];
                $isPast = $race->race_end < now(); $isToday=$race->race_start->isToday();
                    @endphp

                    <div
                        class="bg-white rounded-lg border border-gray-100 shadow-sm hover:shadow-md transition overflow-hidden">
                        <div class="bg-[#44843C] px-6 py-3">
                            <h3 class="text-lg font-bold text-white truncate">Course : {{ $race->race_name }}</h3>
=======
            <h1 class="text-3xl font-bold text-gray-900">Mes courses</h1>
            <p class="mt-2 text-gray-600">Gérez vos courses, validez les équipes et gérez les résultats.</p>
        </div>

        @if($racesWithStats->isEmpty())
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto text-gray-400 mb-4"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 7h10"/><path d="M7 12h10"/><path d="M7 17h10"/></svg>
                <p class="text-gray-500 text-lg">Aucune course n'est assignée à votre compte.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($racesWithStats as $data)

                    @php
                        $race = $data['race'];
                        $isPast = $race->race_end < now();
                        $isToday = $race->race_start->isToday();
                    @endphp
                    
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition overflow-hidden">
                        <!-- Race Header -->
                        <div class="bg-[#44843C] px-6 py-4">
                            <h2 class="text-xl font-bold text-white truncate">{{ $race->race_name }}</h2>
                            <p class="text-white/80 text-sm mt-1">{{ $race->raid->raid_name }}</p>
>>>>>>> origin/stable
                        </div>

                        <div class="px-6 py-4 space-y-3">
                            <div class="flex items-center gap-1 text-gray-700">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-sm">
                                    Début de la course : {{ $race->race_start->format('d/m/Y H:i') }}
                                    @if($isToday)
                                    <span
                                        class="ml-2 px-2 py-0.5 bg-red-100 text-red-800 text-xs font-medium rounded">Aujourd'hui</span>
                                    @elseif($isPast)
                                    <span
                                        class="ml-2 px-2 py-0.5 bg-gray-100 text-gray-600 text-xs font-medium rounded">Terminée</span>
                                    @endif
                            </div>

<<<<<<< HEAD
                            <div class="flex items-center gap-1 text-gray-700">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-sm">
                                    Fin de la course : {{ $race->race_end->format('d/m/Y H:i') }}
                                </span>
                            </div>

                            <div class="flex items-center text-sm text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="mr-2 text-gray-400">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                                {{ $data['total_teams'] }} équipes inscrites
                            </div>

                            <div class="space-y-3">
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="text-gray-500 uppercase tracking-wider">Validation Dossards</span>
                                        <span class="font-medium">{{ $data['validated_teams'] }}/{{ $data['total_teams']}}</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                                        <div class="bg-green-500 h-1.5 rounded-full"
                                            style="width: {{ $data['total_teams'] > 0 ? ($data['validated_teams']/$data['total_teams'])*100 : 0 }}%">
                                        </div>
=======
                            <div class="space-y-3 mb-6">
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 text-gray-400"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                    {{ \Carbon\Carbon::parse($race->race_start)->format('d/m/Y H:i') }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 text-gray-400"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    {{ $data['total_teams'] }} équipes inscrites
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="text-gray-500">Validation Dossards</span>
                                        <span class="font-medium">{{ $data['validated_teams'] }}/{{ $data['total_teams'] }}</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                                        <div class="bg-green-500 h-1.5 rounded-full" style="width: {{ $data['total_teams'] > 0 ? ($data['validated_teams']/$data['total_teams'])*100 : 0 }}%"></div>
>>>>>>> origin/stable
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 space-y-2">
<<<<<<< HEAD
                            <a href="{{ route('race.results.index', $race->race_id) }}"
                                class="flex items-center justify-center gap-2 block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-md font-medium hover:bg-blue-700 transition shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6" />
                                    <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18" />
                                    <path d="M4 22h16" />
                                    <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22" />
                                    <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22" />
                                    <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z" />
                                </svg>
                                Résultats & Classement
                            </a>
                            <a href="{{ route('race.validation', $race->race_id) }}"
                                class="flex items-center justify-center gap-2 block w-full text-center bg-[#44843c] text-white px-4 py-2 rounded-md font-medium hover:bg-[#3a6f33] transition">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg>
=======
                            <a href="{{ route('race.results.index', $race->race_id) }}" 
                               class="flex items-center justify-center gap-2 block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-md font-medium hover:bg-blue-700 transition shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                                Résultats & Classement
                            </a>

                            <a href="{{ route('race.validation', $race->race_id) }}" 
                               class="flex items-center justify-center gap-2 block w-full text-center bg-[#44843c] text-white px-4 py-2 rounded-md font-medium hover:bg-[#3a6f33] transition">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
>>>>>>> origin/stable
                                Vérification & Dossards
                            </a>
                            <div class="grid grid-cols-2 gap-2">
<<<<<<< HEAD
                                <a href="{{ route('race.day-validation', $race->race_id) }}"
                                    class="block text-center bg-white text-gray-700 px-3 py-2 rounded-md text-xs font-medium border border-gray-300 hover:bg-gray-50 transition">Validation
                                    J-J</a>
                                <a href="{{ route('race.bib-distribution', $race->race_id) }}"
                                    class="block text-center bg-white text-gray-700 px-3 py-2 rounded-md text-xs font-medium border border-gray-300 hover:bg-gray-50 transition">Distribution</a>
=======
                                <a href="{{ route('race.day-validation', $race->race_id) }}" 
                                   class="block text-center bg-white text-gray-700 px-3 py-2 rounded-md text-sm font-medium border border-gray-300 hover:bg-gray-50 transition">
                                    Validation J-J
                                </a>
                                
                                <a href="{{ route('race.bib-distribution', $race->race_id) }}" 
                                   class="block text-center bg-white text-gray-700 px-3 py-2 rounded-md text-sm font-medium border border-gray-300 hover:bg-gray-50 transition">
                                    Distribution
                                </a>
>>>>>>> origin/stable
                            </div>
                        </div>
                    </div>
                    @endforeach
            </div>
        </div>
        @endforeach
        @endif
    </div>
</div>
@endsection