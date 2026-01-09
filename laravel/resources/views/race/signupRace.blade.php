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
            
            {{-- 
                CAPACITY LOGIC
                Checks against the 'race_max_team' limit defined in the database.
                Displays visual badges (Full / Almost Full) based on current team count.
            --}}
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

            {{-- 
                AGE RESTRICTIONS DISPLAY
                Dynamically renders complex age rules based on race configuration.
                Only shows if minors are involved (< 18).
            --}}
            @if($race->race_min_age < 18 && ($race->race_limit_age || $race->race_major_age))
                <div class="bg-blue-50 border-2 border-blue-500 rounded-lg p-4 mt-4 mx-auto max-w-2xl text-left">
                    <p class="font-bold text-blue-900 mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Règles d'âge pour cette course
                    </p>
                    <div class="space-y-2 text-sm text-blue-800">
                        <p class="mb-2"><strong>Âge minimum :</strong> {{ $race->race_min_age }} ans</p>
                        <ul class="space-y-1 list-disc list-inside ml-2">
                            @if($race->race_limit_age)
                                <li><strong>{{ $race->race_min_age }}-{{ $race->race_limit_age }} ans :</strong> Un majeur (18 ans ou plus) est obligatoire dans l'équipe</li>
                                @if($race->race_major_age)
                                    <li><strong>{{ $race->race_limit_age }}-{{ $race->race_major_age }} ans :</strong> Majeur non obligatoire si tous les participants de cette tranche d'âge sont licenciés</li>
                                    <li><strong>{{ $race->race_major_age }}+ ans :</strong> Participation libre sans restriction</li>
                                @endif
                            @elseif($race->race_major_age)
                                <li><strong>{{ $race->race_major_age }}+ ans :</strong> Participation libre sans restriction</li>
                            @endif
                        </ul>
                    </div>
                </div>
            @endif
        </div>

        {{-- Form Card --}}
        <div class="bg-white border border-[#d9d9d9] rounded-lg p-7 w-full max-w-[600px]">
            @auth
                {{-- 
                    WORKFLOW: CLUB MANAGER
                    Specific view for Club Managers who want to add members to an existing team.
                    Triggered only if:
                    1. User has "Responsable Club" role.
                    2. User already has a team for this race.
                    3. The URL contains 'add_members' parameter.
                --}}
                @if (auth()->user()->hasRole("Responsable Club") && auth()->user()->team($race->race_id)->isNotEmpty() && request()->has('add_members'))
                    
                    <form action="{{ route('race.register.team', ['id' => $race->race_id]) }}" method="POST" class="space-y-7" id="team-registration-form">
                        @csrf

                        {{-- Team Selector: Triggers a page reload via JS on change to fetch team-specific data --}}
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

                        {{-- Member Selection: Only shown if a team is selected --}}
                        @if($selectedTeamId)
                            <div class="space-y-2">
                                <label class="block text-[#1e1e1e] text-[19.15px] font-normal leading-normal">
                                    Ajouter des membres à l'équipe
                                </label>
                                
                                {{-- List of available club members (fetched from controller based on club relationship) --}}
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

                            <div>
                                <button
                                    type="submit"
                                    class="w-full bg-[#44843c] text-white text-[19.15px] font-normal py-[14.363px] px-4 rounded-lg hover:bg-[#2d5a27] transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-[#44843c] focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                    @if($availableMembers->isEmpty()) disabled @endif
                                >
                                    Inscrire l'équipe à la course
                                </button>
                            </div>
                        @endif
                    </form>

                    {{-- 
                        Javascript for Team Selection
                        Reloads the page with 'selected_team' query param when dropdown changes.
                        This allows the controller to re-fetch available members for that specific team.
                    --}}
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const teamSelect = document.getElementById('team_id');
                            const form = document.getElementById('team-registration-form');
                            
                            if (teamSelect) {
                                // Prevent default submit, use URL redirection instead
                                teamSelect.addEventListener('change', function(e) {
                                    if (this.value) {
                                        const url = new URL(window.location.href);
                                        url.searchParams.set('selected_team', this.value);
                                        window.location.href = url.toString();
                                    }
                                });
                            }
                        });
                    </script>

                @else
                    {{-- 
                        WORKFLOW: STANDARD USER (CREATE TEAM)
                        This section handles new team creation for standard users or admins.
                    --}}
                    <div class="space-y-6">
                        {{-- Blocking State: Max Teams Reached --}}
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

                                {{-- 
                                    Warning: Already Participating
                                    The user is already a *runner* in a team. 
                                    They can create new teams as a *manager*, but cannot run in them.
                                --}}
                                @if($isAlreadyParticipant)
                                    <div class="bg-gradient-to-r from-orange-50 to-orange-100 border-2 border-orange-400 px-6 py-4 rounded-xl shadow-md">
                                        <div class="flex items-start gap-4">
                                            <div class="flex-shrink-0 bg-orange-400 rounded-full p-2">
                                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                </svg>
                                            </div>
                                            <div class="flex-1 text-left">
                                                <p class="text-base text-orange-900 font-bold mb-2">⚠️ Vous participez déjà à cette course</p>
                                                <div class="space-y-2 text-sm text-orange-800">
                                                    <p>Vous êtes <strong>déjà inscrit en tant que participant</strong> dans une équipe pour cette course.</p>

                                                    <div class="bg-white/60 rounded-lg p-3 mt-3 border border-orange-300">
                                                        <p class="font-semibold text-orange-900 mb-2">Ce que vous pouvez faire :</p>
                                                        <ul class="space-y-1 ml-4">
                                                            <li class="flex items-start gap-2">
                                                                <span class="text-green-600 font-bold">✓</span>
                                                                <span>Créer de nouvelles équipes en tant que <strong>responsable d'équipe</strong></span>
                                                            </li>
                                                            <li class="flex items-start gap-2">
                                                                <span class="text-green-600 font-bold">✓</span>
                                                                <span>Gérer et inviter des membres dans ces équipes</span>
                                                            </li>
                                                        </ul>

                                                        <p class="font-semibold text-orange-900 mb-2 mt-3">Ce que vous ne pouvez PAS faire :</p>
                                                        <ul class="space-y-1 ml-4">
                                                            <li class="flex items-start gap-2">
                                                                <span class="text-red-600 font-bold">✗</span>
                                                                <span>Participer vous-même dans ces nouvelles équipes</span>
                                                            </li>
                                                            <li class="flex items-start gap-2">
                                                                <span class="text-red-600 font-bold">✗</span>
                                                                <span>Rejoindre une autre équipe en tant que membre</span>
                                                            </li>
                                                        </ul>
                                                    </div>

                                                    <p class="text-xs text-orange-700 mt-2 italic">
                                                        💡 Un participant ne peut être membre que d'une seule équipe par course.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- License Warning: Reminder for users without a license or PPS --}}
                                @if(!auth()->user()->hasLicence() && !auth()->user()->user_medical_doc_path)
                                    <div class="bg-yellow-50 border border-yellow-200 px-4 py-3 rounded-lg">
                                        <p class="text-sm text-yellow-800">
                                            <strong>Rappel :</strong> Vous n'avez pas de licence. Vous devrez fournir votre numéro PPS (certificat médical) lors de la création de l'équipe ou plus tard avant la course.
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 gap-4">
                                {{-- Option 1: Create a brand new team --}}
                                <a href="{{ route('teams.create', ['race_id' => $race->race_id]) }}"
                                   class="block p-6 border-2 border-gray-200 rounded-lg hover:border-[#44843c] hover:bg-green-50 transition group">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <svg class="w-8 h-8 text-[#44843c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">Créer une nouvelle équipe</h3>
                                        <p class="text-gray-600 text-sm">
                                            Formez votre propre équipe et invitez d'autres participants à vous rejoindre.
                                            Vous serez le responsable de l'équipe.
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <svg class="w-6 h-6 text-gray-400 group-hover:text-[#44843c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </div>
                            </a>

                            {{-- Option 2: Go to My Teams list --}}
                            <a href="{{ route('teams.index') }}"
                               class="block p-6 border-2 border-gray-200 rounded-lg hover:border-[#44843c] hover:bg-green-50 transition group">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <svg class="w-8 h-8 text-[#44843c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">Voir mes équipes</h3>
                                        <p class="text-gray-600 text-sm">
                                            Consultez les équipes dont vous êtes responsable ou membre.
                                            Vous avez peut-être déjà une équipe pour cette course.
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <svg class="w-6 h-6 text-gray-400 group-hover:text-[#44843c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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