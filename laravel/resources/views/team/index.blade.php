@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-6">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="bg-white shadow-md rounded-lg p-6 mb-6 border border-gray-200">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Mes équipes</h1>
                <p class="text-gray-600">Gérez vos équipes et votre certificat médical (PPS)</p>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- PPS Section -->
            @if(!$user->hasLicence())
                <div class="bg-white shadow-md rounded-lg p-6 mb-6 border border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Mon certificat médical (PPS)</h2>

                    @if($user->user_medical_doc_path)
                        <div class="bg-green-50 border border-green-200 px-4 py-3 rounded-lg mb-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-700 mb-1">Votre numéro PPS actuel :</p>
                                    <p class="font-mono text-lg text-gray-900">{{ $user->user_medical_doc_path }}</p>
                                </div>
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 px-4 py-3 rounded-lg mb-4">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <p class="text-sm text-yellow-800">Vous n'avez pas encore ajouté votre numéro PPS.</p>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('teams.update-pps') }}" class="flex gap-3">
                        @csrf
                        <div class="flex-1">
                            <input type="text"
                                   name="pps"
                                   value="{{ old('pps', $user->user_medical_doc_path) }}"
                                   required
                                   pattern="^P[A-Z]{3}\d{3}[A-Z]{3}\d$"
                                   placeholder="PABC123EFG4"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843C] focus:border-[#44843C]">
                            @error('pps')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-1">Format : P + 3 lettres + 3 chiffres + 3 lettres + 1 chiffre</p>
                        </div>
                        <button type="submit" class="px-6 py-2 bg-[#44843C] text-white rounded-lg hover:bg-[#2D5C28] font-medium transition">
                            {{ $user->user_medical_doc_path ? 'Mettre à jour' : 'Ajouter' }}
                        </button>
                    </form>
                </div>
            @endif

            <!-- Teams where user is captain -->
            <div class="bg-white shadow-md rounded-lg p-6 mb-6 border border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">
                    Équipes dont je suis capitaine ({{ $captainedTeams->count() }})
                </h2>

                @if($captainedTeams->count() > 0)
                    <div class="space-y-4">
                        @foreach($captainedTeams as $team)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 hover:border-[#44843C] transition">
                                <div class="flex items-center justify-between mb-3">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $team->team_name }}</h3>
                                        <p class="text-sm text-gray-600">{{ $team->race->raid->raid_name }} - {{ $team->race->race_name }}</p>
                                    </div>
                                    <a href="{{ route('teams.show', $team->team_id) }}"
                                       class="px-4 py-2 bg-[#44843C] text-white rounded-lg hover:bg-[#2D5C28] text-sm font-medium transition">
                                        Voir l'équipe
                                    </a>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm text-gray-600">
                                    <div>
                                        <span class="font-medium">Date:</span> {{ $team->race->race_start->format('d/m/Y') }}
                                    </div>
                                    <div>
                                        <span class="font-medium">Dossard:</span> #{{ $team->team_bib_number }}
                                    </div>
                                    <div>
                                        <span class="font-medium">Membres:</span> {{ $team->participants->count() }}
                                    </div>
                                </div>
                                @if($team->participants->count() > 0)
                                    <div class="mt-3 pt-3 border-t border-gray-200">
                                        <p class="text-xs font-medium text-gray-700 mb-2">Membres :</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($team->participants as $participant)
                                                <div class="px-3 py-1 bg-white border border-gray-200 rounded-full text-xs">
                                                    {{ $participant->user_firstname }} {{ $participant->user_name }}
                                                    @if(!$participant->hasLicence() && !$participant->user_medical_doc_path)
                                                        <span class="text-red-600 ml-1" title="PPS manquant">⚠</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-gray-600">Vous n'êtes capitaine d'aucune équipe pour le moment.</p>
                        <a href="{{ route('home') }}" class="mt-4 inline-block px-6 py-2 bg-[#44843C] text-white rounded-lg hover:bg-[#2D5C28] font-medium transition">
                            Créer une équipe
                        </a>
                    </div>
                @endif
            </div>

            <!-- Teams where user is member -->
            <div class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">
                    Équipes dont je suis membre ({{ $memberTeams->count() }})
                </h2>

                @if($memberTeams->count() > 0)
                    <div class="space-y-4">
                        @foreach($memberTeams as $team)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 hover:border-[#44843C] transition">
                                <div class="flex items-center justify-between mb-3">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $team->team_name }}</h3>
                                        <p class="text-sm text-gray-600">{{ $team->race->raid->raid_name }} - {{ $team->race->race_name }}</p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            Capitaine : {{ $team->captain->user_firstname }} {{ $team->captain->user_name }}
                                        </p>
                                    </div>
                                    <a href="{{ route('teams.show', $team->team_id) }}"
                                       class="px-4 py-2 bg-[#44843C] text-white rounded-lg hover:bg-[#2D5C28] text-sm font-medium transition">
                                        Voir l'équipe
                                    </a>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm text-gray-600">
                                    <div>
                                        <span class="font-medium">Date:</span> {{ $team->race->race_start->format('d/m/Y') }}
                                    </div>
                                    <div>
                                        <span class="font-medium">Dossard:</span> #{{ $team->team_bib_number }}
                                    </div>
                                    <div>
                                        <span class="font-medium">Membres:</span> {{ $team->participants->count() }}
                                    </div>
                                </div>
                                @if(!$user->hasLicence() && !$user->user_medical_doc_path)
                                    <div class="mt-3 pt-3 border-t border-gray-200">
                                        <div class="bg-yellow-50 border border-yellow-200 px-3 py-2 rounded-lg flex items-center gap-2">
                                            <svg class="w-4 h-4 text-yellow-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            <p class="text-xs text-yellow-800">Attention : Votre PPS est manquant. Veuillez l'ajouter ci-dessus.</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-gray-600">Vous n'êtes membre d'aucune équipe pour le moment.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
