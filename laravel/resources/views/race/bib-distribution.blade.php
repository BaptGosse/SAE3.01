@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-br from-[#FDF8F6] via-white to-[#FDF8F6] min-h-screen py-8 px-4">
    <div class="max-w-7xl mx-auto">
        
        {{-- Navigation: Back to Race List --}}
        <div class="mb-8">
            <a href="{{ route('my-races.index') }}" class="inline-flex items-center text-[#5D4037] hover:text-[#5D4037] transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Retour
            </a>
        </div>

        {{-- Page Header --}}
        <div class="text-center mb-10">
            <h1 class="text-5xl font-bold text-[#5D4037] mb-3">Distribution des Dossards</h1>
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
            Dashboard Metrics
            Calculates live statistics to give organizers an overview of the distribution progress.
        --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            @php
                $totalTeams = $race->teams->count();
                
                // STRICT FILTERING: Only teams that have passed ALL 3 checks count as "Ready"
                $readyToDistribute = $race->teams->where('team_presence_checked', true)
                    ->where('team_documents_verified', true)
                    ->where('team_payment_verified', true)
                    ->count();
                    
                $distributed = $race->teams->where('team_bib_distributed', true)->count();
            @endphp
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center">
                    <div class="text-4xl font-bold text-[#5D4037] mb-2">{{ $totalTeams }}</div>
                    <div class="text-gray-600">Équipes totales</div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center">
                    <div class="text-4xl font-bold text-green-600 mb-2">{{ $readyToDistribute }}</div>
                    <div class="text-gray-600">Prêtes pour distribution</div>
                    <div class="text-xs text-gray-500 mt-1">(Validation complète)</div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">{{ $distributed }}</div>
                    <div class="text-gray-600">Dossards distribués</div>
                </div>
            </div>
        </div>

        {{-- Rules Reminder Alert --}}
        <div class="bg-yellow-50 border-2 border-yellow-200 rounded-xl p-6 mb-8">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-yellow-600 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h3 class="font-bold text-yellow-800 mb-1">Information importante</h3>
                    <p class="text-yellow-700 text-sm">
                        Un dossard ne peut être distribué que si l'équipe a validé les 3 critères : 
                        <span class="font-bold">Présence ✓ Documents ✓ Paiement ✓</span>
                    </p>
                </div>
            </div>
        </div>

        {{-- Team Grid --}}
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-3xl font-bold text-[#5D4037] mb-6">Liste des équipes</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($race->teams as $team)
                {{-- Dynamic Class: Changes border and background if bib is already distributed --}}
                <div class="border-2 {{ $team->team_bib_distributed ? 'border-green-300 bg-green-50' : 'border-gray-200' }} rounded-xl p-6 transition hover:shadow-lg">
                    
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $team->team_name }}</h3>
                            <p class="text-sm text-gray-600">
                                Capitaine: {{ $team->captain->user_firstname }} {{ $team->captain->user_name }}
                            </p>
                        </div>
                        @if($team->team_bib_distributed)
                            <div class="text-3xl">✅</div>
                        @endif
                    </div>

                    {{-- Bib Number Display --}}
                    <div class="mb-4 p-3 bg-gray-100 rounded-lg text-center">
                        <div class="text-xs text-gray-600 mb-1">Dossard</div>
                        <div class="text-2xl font-mono font-bold text-[#5D4037]">
                            {{ $team->team_bib_number }}
                        </div>
                    </div>

                    {{-- Status Checklist: Visual breakdown of the 3 requirements --}}
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Présence</span>
                            <span class="{{ $team->team_presence_checked ? 'text-green-600' : 'text-red-600' }}">
                                {{ $team->team_presence_checked ? '✓' : '✗' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Documents</span>
                            <span class="{{ $team->team_documents_verified ? 'text-green-600' : 'text-red-600' }}">
                                {{ $team->team_documents_verified ? '✓' : '✗' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Paiement</span>
                            <span class="{{ $team->team_payment_verified ? 'text-green-600' : 'text-red-600' }}">
                                {{ $team->team_payment_verified ? '✓' : '✗' }}
                            </span>
                        </div>
                    </div>

                    {{-- 
                        Logic Gate:
                        Defines if the "Distribute" action is allowed.
                    --}}
                    @php
                        $isFullyValidated = $team->team_presence_checked 
                            && $team->team_documents_verified 
                            && $team->team_payment_verified;
                    @endphp

                    {{-- Action Area --}}
                    @if($team->team_bib_distributed)
                        {{-- State 1: Already Done --}}
                        <div class="bg-green-100 border-2 border-green-300 rounded-lg px-4 py-3 text-center">
                            <span class="text-green-800 font-bold text-sm">Dossard distribué</span>
                        </div>
                    @elseif($isFullyValidated)
                        {{-- State 2: Ready to Distribute (Form Submission) --}}
                        <form method="POST" action="{{ route('race.distribute-bib', $team->team_id) }}" 
                            onsubmit="return confirm('Confirmer la distribution du dossard {{ $team->team_bib_number }} ?')">
                            @csrf
                            <button type="submit" 
                                class="w-full bg-gradient-to-r from-[#5D4037] to-[#5D4037] text-white rounded-lg px-4 py-3 font-bold hover:opacity-90 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                🎫 Distribuer le dossard
                            </button>
                        </form>
                    @else
                        {{-- State 3: Blocked (Incomplete validation) --}}
                        <div class="bg-gray-100 border-2 border-gray-300 rounded-lg px-4 py-3 text-center">
                            <span class="text-gray-600 font-semibold text-sm">Validation incomplète</span>
                        </div>
                    @endif
                </div>
                @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    Aucune équipe inscrite à cette course
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection