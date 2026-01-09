@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-br from-[#FDF8F6] via-white to-[#FDF8F6] min-h-screen py-8 px-4">
    <div class="max-w-7xl mx-auto">
        
        {{-- Navigation --}}
        <div class="mb-8">
            <a href="{{ route('my-races.index') }}" class="inline-flex items-center text-[#5D4037] hover:text-[#5D4037] transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Retour
            </a>
        </div>

        {{-- Page Title: Displays Race and Raid context --}}
        <div class="text-center mb-10">
            <h1 class="text-5xl font-bold text-[#5D4037] mb-3">Vérification de la course</h1>
            <p class="text-xl text-gray-600">{{ $race->race_name }}</p>
            <p class="text-gray-500 mt-2">{{ $race->raid->raid_name }} - {{ Carbon\Carbon::parse($race->race_start)->format('d/m/Y à H:i') }}</p>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-lg">
                <p class="text-green-800 font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
                <p class="text-red-800 font-semibold">{{ session('error') }}</p>
            </div>
        @endif

        {{-- 
            KPI Dashboard (Key Performance Indicators)
            Displays summary statistics passed from the controller via $validationResults
        --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            {{-- Team Count --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center">
                    <div class="text-4xl font-bold text-[#5D4037] mb-2">{{ $validationResults['teams_count'] }}</div>
                    <div class="text-gray-600">Équipes inscrites</div>
                </div>
            </div>
            
            {{-- Participant Count --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center">
                    <div class="text-4xl font-bold text-[#5D4037] mb-2">{{ $validationResults['total_participants'] }}</div>
                    <div class="text-gray-600">Participants totaux</div>
                    <div class="text-sm text-gray-500 mt-2">
                        (Min: {{ $race->race_min_participant }} / Max: {{ $race->race_max_participant }})
                    </div>
                </div>
            </div>
            
            {{-- Global Validation Status --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center">
                    @if($validationResults['is_valid'])
                        <div class="text-4xl mb-2">✅</div>
                        <div class="text-green-600 font-bold">Course valide</div>
                    @else
                        <div class="text-4xl mb-2">⚠️</div>
                        <div class="text-red-600 font-bold">Problèmes détectés</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Blocking Errors List --}}
        @if(count($validationResults['errors']) > 0)
            <div class="bg-red-50 border-2 border-red-200 rounded-xl p-6 mb-8">
                <h2 class="text-2xl font-bold text-red-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    Erreurs bloquantes
                </h2>
                <ul class="space-y-2">
                    @foreach($validationResults['errors'] as $error)
                        <li class="flex items-start gap-2">
                            <span class="text-red-600 font-bold">•</span>
                            <span class="text-red-800">{{ $error }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Warnings List (Non-blocking issues) --}}
        @if(count($validationResults['warnings']) > 0)
            <div class="bg-yellow-50 border-2 border-yellow-200 rounded-xl p-6 mb-8">
                <h2 class="text-2xl font-bold text-yellow-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    Avertissements
                </h2>
                <ul class="space-y-2">
                    @foreach($validationResults['warnings'] as $warning)
                        <li class="flex items-start gap-2">
                            <span class="text-yellow-600 font-bold">•</span>
                            <span class="text-yellow-800">{{ $warning }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Detailed Team List --}}
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <h2 class="text-3xl font-bold text-[#5D4037] mb-6">Détails des équipes et liaisons majeur-mineur</h2>

            <div class="space-y-6">
                @forelse($race->teams as $team)
                    @php
                        // Pre-calculate age logic for all participants in this team
                        $raceDate = $race->race_start;
                        
                        // Map over participants to attach calculated properties (age, major status)
                        $participantsWithAge = $team->participants->map(function ($participant) use ($raceDate) {
                            $birthDate = \Carbon\Carbon::parse($participant->user_birth_date);
                            // Important: Age is calculated relative to the RACE START DATE, not today
                            $age = $birthDate->diffInYears($raceDate);
                            return [
                                'participant' => $participant,
                                'age' => $age,
                                'is_major' => $age >= 18,
                            ];
                        });

                        // Fetch existing relationships from the pivot table (vik_participates_in)
                        // This identifies who is responsible for whom within this specific team context
                        $currentResponsibles = DB::table('vik_participates_in')
                            ->where('team_id', $team->team_id)
                            ->get()
                            ->pluck('responsible_user_id', 'user_id')
                            ->toArray();

                        // Check if team contains any minors
                        $hasMinors = $participantsWithAge->filter(fn($data) => !$data['is_major'])->isNotEmpty();
                    @endphp

                    <div class="border-2 border-gray-200 rounded-lg overflow-hidden">
                        {{-- Team Header --}}
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">{{ $team->team_name }}</h3>
                                    <p class="text-sm text-gray-600">Capitaine: {{ $team->captain->user_firstname }} {{ $team->captain->user_name }}</p>
                                </div>
                                <div class="text-right">
                                    {{-- Bib Number Display Logic --}}
                                    @if($team->team_bib_number && !is_numeric($team->team_bib_number))
                                        <span class="inline-block bg-[#44843C] text-white px-3 py-1 rounded-full font-mono font-bold text-sm">
                                            {{ $team->team_bib_number }}
                                        </span>
                                    @else
                                        <span class="inline-block bg-gray-200 text-gray-600 px-3 py-1 rounded-full text-sm">
                                            Pas de dossard
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Participants Table --}}
                        <div class="p-6">
                            <table class="w-full">
                                <thead class="border-b border-gray-200">
                                    <tr>
                                        <th class="text-left py-2 text-xs font-bold text-gray-600 uppercase">Participant</th>
                                        <th class="text-center py-2 text-xs font-bold text-gray-600 uppercase">Âge le jour J</th>
                                        <th class="text-center py-2 text-xs font-bold text-gray-600 uppercase">Statut</th>
                                        <th class="text-left py-2 text-xs font-bold text-gray-600 uppercase">Responsable lié</th>
                                        <th class="text-center py-2 text-xs font-bold text-gray-600 uppercase">PPS/Licence</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($participantsWithAge as $data)
                                        @php
                                            $participant = $data['participant'];
                                            $age = $data['age'];
                                            $isMajor = $data['is_major'];
                                            
                                            // Find linked responsible adult if exists
                                            $responsibleId = $currentResponsibles[$participant->user_id] ?? null;
                                            $responsible = $responsibleId ? \App\Models\User::find($responsibleId) : null;

                                            // Determine if this specific participant requires a responsible adult
                                            // based on Race Rules (min_age, limit_age, major_age)
                                            $needsResponsible = false;
                                            if ($race->race_min_age < 18) {
                                                if ($race->race_limit_age && $age < $race->race_limit_age) {
                                                    $needsResponsible = true;
                                                } elseif ($race->race_limit_age && $race->race_major_age && $age >= $race->race_limit_age && $age < $race->race_major_age && !$participant->hasLicence()) {
                                                    $needsResponsible = true;
                                                }
                                            }
                                        @endphp
                                        <tr>
                                            <td class="py-3">
                                                <span class="font-semibold text-gray-900">{{ $participant->user_firstname }} {{ $participant->user_name }}</span>
                                            </td>
                                            <td class="text-center py-3">
                                                <span class="font-mono text-gray-700">{{ $age }} ans</span>
                                            </td>
                                            <td class="text-center py-3">
                                                @if($isMajor)
                                                    <span class="inline-block bg-[#44843C] text-white px-2 py-1 rounded text-xs font-bold">Majeur</span>
                                                @else
                                                    <span class="inline-block bg-[#FF9800] text-white px-2 py-1 rounded text-xs font-bold">Mineur</span>
                                                @endif
                                            </td>
                                            <td class="py-3">
                                                {{-- Display Linked Responsible or Warning if missing --}}
                                                @if($needsResponsible)
                                                    @if($responsible)
                                                        <span class="text-[#44843C] font-semibold">✓ {{ $responsible->user_firstname }} {{ $responsible->user_name }}</span>
                                                    @else
                                                        <span class="text-red-600 font-semibold">⚠ Aucun responsable lié</span>
                                                    @endif
                                                @else
                                                    <span class="text-gray-400 text-sm">Non requis</span>
                                                @endif
                                            </td>
                                            <td class="text-center py-3">
                                                @if($participant->user_medical_doc_path)
                                                    <span class="text-[#44843C]" title="PPS: {{ $participant->user_medical_doc_path }}">✓ PPS</span>
                                                @elseif($participant->hasLicence())
                                                    <span class="text-[#44843C]">✓ Licence</span>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        Aucune équipe inscrite
                    </div>
                @endforelse
            </div>

            {{-- 
                Action Button: Generate Bibs
                Only shown if the race is strictly valid (no blocking errors) AND has teams.
            --}}
            @if($validationResults['is_valid'] && $race->teams->count() > 0)
                <div class="mt-8 flex justify-center">
                    <form method="POST" action="{{ route('race.generate-bibs', $race->race_id) }}" onsubmit="return confirm('Confirmer la génération des dossards pour toutes les équipes ?')">
                        @csrf
                        <button type="submit" class="px-8 py-4 bg-[#44843C] text-white rounded-lg font-bold text-lg hover:bg-[#2D5C28] transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            🎫 Générer tous les dossards
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection