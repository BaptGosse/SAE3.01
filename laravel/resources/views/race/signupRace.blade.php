@extends('layouts.app')

@section('content')
<div class="bg-white flex flex-col min-h-screen">

    {{-- Hero Form Section --}}
    <main class="bg-[#f5f5f5] flex-1 flex flex-col items-center justify-center px-6 py-20">
        {{-- Title --}}
        <div class="mb-8 text-center">
            <h1 class="text-[72px] font-bold text-[#5D4037] tracking-[-2.16px] leading-tight">
                Inscription à la course
            </h1>
            @if($race->race_max_team)
                <p class="text-lg text-gray-600 mt-2">
                    Équipes inscrites : {{ $teamsCount }} / {{ $race->race_max_team }}
                    @if($maxTeamsReached)
                        <span class="ml-2 px-3 py-1 bg-red-100 text-red-700 text-sm rounded-full font-medium">Complet</span>
                    @elseif($teamsCount >= $race->race_max_team * 0.8)
                        <span class="ml-2 px-3 py-1 bg-yellow-100 text-yellow-700 text-sm rounded-full font-medium">Bientôt complet</span>
                    @endif
                </p>
            @endif
        </div>

        {{-- Form Card --}}
        <div class="bg-white border border-[#d9d9d9] rounded-lg p-7 w-full max-w-[600px]">
            @auth
                @if (auth()->user()->hasRole("Responsable Club") && auth()->user()->team($race->race_id)->isNotEmpty())
                    {{-- Formulaire Responsable Club --}}
                    <form action="{{ route('race.register.team', ['id' => $race->race_id]) }}" method="POST" class="space-y-7" id="team-registration-form">
                        @csrf

                        {{-- Sélection de l'équipe --}}
                        <div class="space-y-2">
                            <label for="team_id" class="block text-[#1e1e1e] text-[19.15px] font-normal leading-normal">
                                Sélectionner une équipe
                            </label>
                            <select 
                                id="team_id" 
                                name="team_id" 
                                class="w-full px-4 py-3 border border-[#d9d9d9] rounded-lg text-[#1e1e1e] text-base focus:outline-none focus:ring-2 focus:ring-[#44843C] focus:border-transparent @error('team_id') border-red-500 @enderror"
                                required
                                onchange="this.form.submit();"
                            >
                                <option value="">-- Choisir une équipe --</option>
                                @foreach (auth()->user()->team($race->race_id) as $team)
                                    <option value="{{ $team->team_id }}" 
                                            {{ $selectedTeamId == $team->team_id ? 'selected' : '' }}>
                                        {{ $team->team_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('team_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        @if($selectedTeamId)
                            {{-- Sélection des membres du club --}}
                            <div class="space-y-2">
                                <label class="block text-[#1e1e1e] text-[19.15px] font-normal leading-normal">
                                    Ajouter des membres à l'équipe
                                </label>
                                
                                <div class="max-h-64 overflow-y-auto border border-[#d9d9d9] rounded-lg p-4 space-y-2 bg-white">
                                    @forelse ($availableMembers as $member)
                                        <label class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded cursor-pointer transition">
                                            <input 
                                                type="checkbox" 
                                                name="members[]" 
                                                value="{{ $member->user_id }}"
                                                class="w-5 h-5 text-[#44843C] border-gray-300 rounded focus:ring-2 focus:ring-[#44843C]"
                                                {{ in_array($member->user_id, old('members', [])) ? 'checked' : '' }}
                                            >
                                            <span class="text-[#1e1e1e] text-base flex-1">
                                                {{ $member->user_firstname }} {{ $member->user_name }}
                                                <span class="text-gray-500 text-sm block">Licence: {{ $member->pivot->memb_license_number ?? 'N/A' }}</span>
                                            </span>
                                        </label>
                                    @empty
                                        <p class="text-gray-500 text-center py-4">
                                            Tous les membres de vos clubs sont déjà inscrits dans cette équipe
                                        </p>
                                    @endforelse
                                </div>
                                
                                @error('members')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                                
                                <p class="text-gray-600 text-sm mt-2">
                                    💡 Sélectionnez les membres de votre club que vous souhaitez ajouter à l'équipe
                                </p>
                            </div>

                            {{-- Submit Button --}}
                            <div>
                                <button 
                                    type="submit" 
                                    class="w-full bg-[#5D4037] text-[#f5f5f5] text-[19.15px] font-normal py-[14.363px] px-4 rounded-lg hover:bg-[#2d1d19] transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-[#5D4037] focus:ring-offset-2"
                                    {{ $availableMembers->isEmpty() ? 'disabled' : '' }}
                                >
                                    Inscrire l'équipe à la course
                                </button>
                            </div>
                        @endif
                    </form>

                    {{-- Script pour recharger la page avec l'équipe sélectionnée --}}
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const teamSelect = document.getElementById('team_id');
                            const form = document.getElementById('team-registration-form');
                            
                            if (teamSelect) {
                                // Empêcher la soumission normale du form quand on change d'équipe
                                teamSelect.addEventListener('change', function(e) {
                                    if (this.value) {
                                        // Construire l'URL avec le paramètre selected_team
                                        const url = new URL(window.location.href);
                                        url.searchParams.set('selected_team', this.value);
                                        
                                        // Rediriger vers la nouvelle URL
                                        window.location.href = url.toString();
                                    }
                                });
                            }
                        });
                    </script>

                @else
                    {{-- Tous les utilisateurs - Créer une équipe --}}
                    <div class="space-y-6">
                        @if($maxTeamsReached)
                            <div class="bg-red-50 border-l-4 border-red-400 p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-red-800">Inscriptions fermées</h3>
                                        <div class="mt-2 text-sm text-red-700">
                                            <p>Le nombre maximal d'équipes ({{ $race->race_max_team }}) pour cette course est atteint.</p>
                                            <p class="mt-2">Il n'est plus possible de créer une nouvelle équipe pour cette course.</p>
                                        </div>
                                        <div class="mt-4">
                                            <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition">
                                                Retour à l'accueil
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center space-y-4">
                                <h2 class="text-2xl font-bold text-gray-800">Comment souhaitez-vous participer ?</h2>
                                <p class="text-gray-600">Choisissez votre mode de participation pour cette course</p>
                                @if(!auth()->user()->hasLicence() && !auth()->user()->user_medical_doc_path)
                                    <div class="bg-yellow-50 border border-yellow-200 px-4 py-3 rounded-lg">
                                        <p class="text-sm text-yellow-800">
                                            <strong>Rappel :</strong> Vous n'avez pas de licence. Vous devrez fournir votre numéro PPS (certificat médical) lors de la création de l'équipe ou plus tard avant la course.
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 gap-4">
                                {{-- Option 1: Créer une nouvelle équipe --}}
                                <a href="{{ route('teams.create', ['race_id' => $race->race_id]) }}"
                                   class="block p-6 border-2 border-gray-200 rounded-lg hover:border-[#44843C] hover:bg-green-50 transition group">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <svg class="w-8 h-8 text-[#44843C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">Créer une nouvelle équipe</h3>
                                        <p class="text-gray-600 text-sm">
                                            Formez votre propre équipe et invitez d'autres participants à vous rejoindre.
                                            Vous serez le capitaine de l'équipe.
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <svg class="w-6 h-6 text-gray-400 group-hover:text-[#44843C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </div>
                            </a>

                            {{-- Option 2: Mes équipes existantes --}}
                            <a href="{{ route('teams.index') }}"
                               class="block p-6 border-2 border-gray-200 rounded-lg hover:border-[#44843C] hover:bg-green-50 transition group">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <svg class="w-8 h-8 text-[#44843C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">Voir mes équipes</h3>
                                        <p class="text-gray-600 text-sm">
                                            Consultez les équipes dont vous êtes capitaine ou membre.
                                            Vous avez peut-être déjà une équipe pour cette course.
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <svg class="w-6 h-6 text-gray-400 group-hover:text-[#44843C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        </div>

                            <div class="pt-4 border-t border-gray-200">
                                <a href="{{ route('home') }}"
                                   class="text-gray-600 hover:text-gray-800 text-sm flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    Retour à l'accueil
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            @endauth
        </div>
    </main>
</div>
@endsection