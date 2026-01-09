@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12">
    {{-- Navigation: Return to the main Raid details page --}}
    <div class="mb-6">
        <a href="{{ route('raid.show', $raid->raid_id) }}" class="text-gray-500 hover:text-gray-900 underline">
            ← Retour au raid
        </a>
    </div>
    
    {{-- Global Header & Total Count --}}
    <div class="flex justify-between items-center mb-8 border-b pb-4">
        <h1 class="text-3xl font-bold text-gray-900">Statistiques : {{ $raid->raid_name }}</h1>
        <div class="text-right">
            <span class="block text-sm text-gray-500">Total inscrits</span>
            <span class="text-2xl font-bold text-green-700">
                {{-- 
                    Calculation Logic: 
                    Iterates through all races in this raid ($raid->races), 
                    then sums up the count of teams in each race using a closure.
                --}}
                {{ $raid->races->sum(fn($race) => $race->teams->count()) }} équipes
            </span>
        </div>
    </div>

    <div class="space-y-12">
        {{-- Main Loop: Iterate through each Race category (e.g., "Expert", "Discovery") --}}
        @foreach($raid->races as $race)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                
                {{-- Race Header: Displays Name, Difficulty, and Team Count for this specific race --}}
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">{{ $race->race_name }}</h2>
                        <span class="text-xs text-gray-500 uppercase font-bold">{{ $race->race_difficulty }}</span>
                    </div>
                    <span class="bg-white border border-gray-300 px-3 py-1 rounded-full text-sm font-bold">
                        {{ $race->teams->count() }} équipes
                    </span>
                </div>

                {{-- Conditional Rendering: Only show the table if there are teams registered --}}
                @if($race->teams->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 text-gray-600 text-sm uppercase tracking-wider">
                                    {{-- Table Headers --}}
                                    <th class="px-6 py-3 font-semibold border-b w-1/4">Équipe & Capitaine</th>
                                    <th class="px-6 py-3 font-semibold border-b w-1/3">Membres de l'équipe</th> 
                                    <th class="px-6 py-3 font-semibold border-b text-center">Dossard</th>
                                    <th class="px-6 py-3 font-semibold border-b text-center">Paiement</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                {{-- Inner Loop: Iterate through teams belonging to the current race --}}
                                @foreach($race->teams as $team)
                                    <tr class="hover:bg-gray-50 transition align-top">
                                        {{-- Column 1: Team Name & Captain Details --}}
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-gray-900 text-lg">{{ $team->team_name }}</div>
                                            <div class="text-sm text-gray-500 mt-1">
                                                <span class="font-semibold">Capitaine :</span><br>
                                                {{-- Accessing the User model associated with the team (the captain) --}}
                                                {{ $team->user->user_firstname }} {{ $team->user->user_name }}
                                                <span class="text-xs text-gray-400 block">{{ $team->user->user_email }}</span>
                                            </div>
                                        </td>

                                        {{-- Column 2: List of Team Members --}}
                                        <td class="px-6 py-4">
                                            @if($team->members->count() > 0)
                                                <ul class="list-disc list-inside text-sm text-gray-700 space-y-1">
                                                    {{-- Nested Loop: Iterate through members of this specific team --}}
                                                    @foreach($team->members as $member)
                                                        <li>
                                                            {{ $member->user_firstname }} {{ $member->user_name }}

                                                            {{-- Check if the current member is the captain (matches team creator ID) --}}
                                                            @if($member->user_id === $team->user_id)
                                                                <span class="text-xs text-orange-600 font-bold ml-1">(C)</span>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <span class="text-gray-400 italic text-sm">Aucun membre associé</span>
                                            @endif
                                        </td>

                                        {{-- Column 3: Bib Number (Dossard) --}}
                                        <td class="px-6 py-4 text-center font-mono font-bold text-gray-700 text-lg">
                                            {{-- Use null coalescing operator to show '--' if no bib is assigned --}}
                                            {{ $team->team_bib_number ?? '--' }}
                                        </td>

                                        {{-- Column 4: Payment Status Badge --}}
                                        <td class="px-6 py-4 text-center">
                                            @if($team->team_has_paid)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                                    ✅ Payé
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                                    ⏳ En attente
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    {{-- Empty State: Displayed if a race has 0 teams --}}
                    <div class="p-8 text-center text-gray-500 italic">
                        Aucune équipe inscrite pour le moment sur cette course.
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection