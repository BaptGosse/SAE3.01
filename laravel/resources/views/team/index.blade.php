@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-6">
            <div class="max-w-6xl mx-auto">
                <!-- Header -->
                <div class="bg-white shadow-md rounded-lg p-6 mb-8 border border-gray-200">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Mes Inscriptions</h1>
                    <p class="text-gray-600">Retrouvez ici toutes les courses auxquelles vous êtes inscrit, en tant que responsable d'équipe ou participant.</p>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- 2-column layout: Captain teams | Member teams -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
                    <!-- Races where user is captain -->
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-800 mb-4">
                            Courses dont je suis responsable d'équipe ({{ $captainedRaces->count() }})
                        </h2>

                        @if($captainedRaces->count() > 0)
                            <div class="space-y-4 sm:space-y-6">
                                @foreach($captainedRaces as $race)
                                    <div class="bg-white border-2 border-[#44843c]/30 rounded-xl shadow-lg overflow-hidden">
                                        <div class="bg-[#44843c] p-3 sm:p-4">
                                            <h3 class="text-base sm:text-xl font-bold text-white">{{ $race->race_name }}</h3>
                                            <p class="text-xs sm:text-sm text-white/90">{{ $race->raid->raid_name }} - {{ $race->race_start->format('d/m/Y') }}</p>
                                        </div>
                                        @foreach($race->teams as $team)
                                            <div class="p-3 sm:p-4">
                                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-3 gap-2">
                                                    <h4 class="text-base sm:text-lg font-semibold text-gray-700">{{ $team->team_name }}</h4>
                                                    <a href="{{ route('teams.show', $team->team_id) }}" class="px-4 py-2 bg-[#44843c] text-white text-xs sm:text-sm rounded-lg hover:bg-[#2d5a27] font-medium transition text-center">
                                                        Gérer l'équipe
                                                    </a>
                                                </div>
                                                <div class="mt-3 pt-3 border-t border-gray-200">
                                                    <p class="text-xs font-medium text-gray-700 mb-2">Participants :</p>
                                                    <div class="flex flex-wrap gap-2">
                                                        @foreach($team->participants as $participant)
                                                            <div class="px-3 py-1 bg-gray-100 border border-gray-300 rounded-full text-xs">
                                                                {{ $participant->user_firstname }} {{ $participant->user_name }}
                                                                @if($participant->user_id === $team->captain->user_id)
                                                                    <span class="font-bold text-[#44843c]">(Responsable)</span>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center bg-white rounded-lg shadow-md border p-6 sm:p-8">
                                <p class="text-sm sm:text-base text-gray-600">Vous n'êtes responsable d'aucune équipe pour le moment.</p>
                                <a href="{{ route('home') }}" class="mt-4 inline-block px-4 sm:px-6 py-2 bg-[#44843c] text-white text-sm rounded-lg hover:bg-[#2d5a27] font-medium transition">
                                    Inscrire mon équipe
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Races where user is member -->
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-800 mb-4">
                            Courses dont je suis participant ({{ $memberRaces->count() }})
                        </h2>

                        @if($memberRaces->count() > 0)
                            <div class="space-y-4 sm:space-y-6">
                                @foreach($memberRaces as $race)
                                    <div class="bg-white border border-gray-300 rounded-xl shadow-md overflow-hidden">
                                        <div class="bg-gray-100 p-3 sm:p-4 border-b border-gray-300">
                                            <h3 class="text-base sm:text-lg font-semibold text-gray-800">{{ $race->race_name }}</h3>
                                            <p class="text-xs sm:text-sm text-gray-600">{{ $race->raid->raid_name }} - {{ $race->race_start->format('d/m/Y') }}</p>
                                        </div>
                                        @foreach($race->teams as $team)
                                            <div class="p-3 sm:p-4">
                                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-3 gap-2">
                                                    <div>
                                                        <h4 class="text-sm sm:text-md font-semibold text-gray-700">{{ $team->team_name }}</h4>
                                                        <p class="text-xs text-gray-500 mt-1">
                                                            Responsable d'équipe : {{ $team->captain->user_firstname }} {{ $team->captain->user_name }}
                                                        </p>
                                                    </div>
                                                    <a href="{{ route('teams.show', $team->team_id) }}" class="px-4 py-2 bg-gray-600 text-white text-xs sm:text-sm rounded-lg hover:bg-gray-700 font-medium transition text-center">
                                                        Voir l'équipe
                                                    </a>
                                                </div>
                                                <div class="mt-3 pt-3 border-t border-gray-200">
                                                    <p class="text-xs font-medium text-gray-700 mb-2">Participants :</p>
                                                    <div class="flex flex-wrap gap-2">
                                                        @foreach($team->participants as $participant)
                                                            <div class="px-3 py-1 bg-white border border-gray-300 rounded-full text-xs">
                                                                {{ $participant->user_firstname }} {{ $participant->user_name }}
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center bg-white rounded-lg shadow-md border p-6 sm:p-8">
                                <p class="text-sm sm:text-base text-gray-600">Vous n'êtes inscrit dans aucune autre équipe.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
