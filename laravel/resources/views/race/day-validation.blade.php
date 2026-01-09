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

        {{-- Header Info --}}
        <div class="text-center mb-10">
            <h1 class="text-5xl font-bold text-[#5D4037] mb-3">Validation Jour J</h1>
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
            Calculates validation progress directly in the view.
        --}}
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
            @php
                $totalTeams = $race->teams->count();
                // Filter collections to count specific boolean flags
                $presenceChecked = $race->teams->where('team_presence_checked', true)->count();
                $documentsVerified = $race->teams->where('team_documents_verified', true)->count();
                $paymentVerified = $race->teams->where('team_payment_verified', true)->count();
            @endphp
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center">
                    <div class="text-3xl font-bold text-[#5D4037] mb-2">{{ $totalTeams }}</div>
                    <div class="text-gray-600 text-sm">Équipes totales</div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center">
                    <div class="text-3xl font-bold text-blue-600 mb-2">{{ $presenceChecked }}/{{ $totalTeams }}</div>
                    <div class="text-gray-600 text-sm">Présence</div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center">
                    <div class="text-3xl font-bold text-green-600 mb-2">{{ $documentsVerified }}/{{ $totalTeams }}</div>
                    <div class="text-gray-600 text-sm">Documents</div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-center">
                    <div class="text-3xl font-bold text-purple-600 mb-2">{{ $paymentVerified }}/{{ $totalTeams }}</div>
                    <div class="text-gray-600 text-sm">Paiement</div>
                </div>
            </div>
        </div>

        {{-- Main Checklist Section --}}
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-3xl font-bold text-[#5D4037] mb-6">Checklist des équipes</h2>
            
            <div class="space-y-4">
                @forelse($race->teams as $team)
                <div class="border-2 border-gray-200 rounded-xl p-6 hover:border-[#5D4037] transition">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        
                        {{-- Team Info Column --}}
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $team->team_name }}</h3>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p><span class="font-semibold">Capitaine:</span> {{ $team->captain->user_firstname }} {{ $team->captain->user_name }}</p>
                                <p><span class="font-semibold">Dossard:</span> 
                                    <span class="font-mono bg-gray-100 px-2 py-1 rounded">{{ $team->team_bib_number }}</span>
                                </p>
                                <p><span class="font-semibold">Participants:</span> {{ $team->participants->count() }}</p>
                            </div>
                        </div>

                        {{-- 
                            Validation Form 
                            Uses 'onchange="this.form.submit()"' for instant updates without a submit button.
                            Method PATCH is used for partial updates.
                        --}}
                        <form method="POST" action="{{ route('race.update-team-validation', $team->team_id) }}" class="flex flex-wrap lg:flex-nowrap items-center gap-3">
                            @csrf
                            @method('PATCH')
                            
                            {{-- Checkbox 1: Presence --}}
                            <label class="flex items-center gap-2 bg-blue-50 px-4 py-3 rounded-lg cursor-pointer hover:bg-blue-100 transition">
                                <input type="checkbox" name="presence_checked" value="1" 
                                    {{ $team->team_presence_checked ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                    class="w-5 h-5 text-blue-600 rounded focus:ring-2 focus:ring-blue-500">
                                <span class="font-semibold text-blue-800 text-sm">Présence</span>
                            </label>
                            
                            {{-- Checkbox 2: Documents --}}
                            <label class="flex items-center gap-2 bg-green-50 px-4 py-3 rounded-lg cursor-pointer hover:bg-green-100 transition">
                                <input type="checkbox" name="documents_verified" value="1" 
                                    {{ $team->team_documents_verified ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                    class="w-5 h-5 text-green-600 rounded focus:ring-2 focus:ring-green-500">
                                <span class="font-semibold text-green-800 text-sm">Documents</span>
                            </label>
                            
                            {{-- Checkbox 3: Payment --}}
                            <label class="flex items-center gap-2 bg-purple-50 px-4 py-3 rounded-lg cursor-pointer hover:bg-purple-100 transition">
                                <input type="checkbox" name="payment_verified" value="1" 
                                    {{ $team->team_payment_verified ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                    class="w-5 h-5 text-purple-600 rounded focus:ring-2 focus:ring-purple-500">
                                <span class="font-semibold text-purple-800 text-sm">Paiement</span>
                            </label>

                            {{-- Visual Success Indicator --}}
                            @if($team->team_presence_checked && $team->team_documents_verified && $team->team_payment_verified)
                                <div class="text-2xl">✅</div>
                            @endif
                        </form>
                    </div>

                    {{-- Collapsible Participant Details --}}
                    @if($team->participants->count() > 0)
                        <details class="mt-4">
                            <summary class="cursor-pointer text-sm text-gray-600 hover:text-gray-900 font-semibold">
                                Voir les {{ $team->participants->count() }} participants
                            </summary>
                            <div class="mt-3 pl-4 border-l-2 border-gray-200">
                                <ul class="space-y-2 text-sm">
                                    @foreach($team->participants as $participant)
                                    <li class="flex items-center justify-between">
                                        <span>{{ $participant->user_firstname }} {{ $participant->user_name }}</span>
                                        <div class="flex gap-2">
                                            {{-- Individual Status Badges --}}
                                            @if($participant->hasLicence())
                                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">Licencié</span>
                                            @elseif($participant->user_medical_doc_path)
                                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">PPS OK</span>
                                            @else
                                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold">⚠️ Docs manquants</span>
                                            @endif
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </details>
                    @endif
                </div>
                @empty
                <div class="text-center py-12 text-gray-500">
                    Aucune équipe inscrite à cette course
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection