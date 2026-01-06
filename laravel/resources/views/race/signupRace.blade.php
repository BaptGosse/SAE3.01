@extends('layouts.app')

@section('content')
<div class="bg-white flex flex-col min-h-screen">

    {{-- Hero Form Section --}}
    <main class="bg-[#f5f5f5] flex-1 flex flex-col items-center justify-center px-6 py-20">
        {{-- Title --}}
        <div class="mb-8 text-center">
            <h1 class="text-[72px] font-bold text-[#3e2723] tracking-[-2.16px] leading-tight">
                Inscription à la course
            </h1>
        </div>

        {{-- Form Card --}}
        <div class="bg-white border border-[#d9d9d9] rounded-lg p-7 w-full max-w-[600px]">
            @auth
                @if (!auth()->user()->hasLicence())
                    {{-- Formulaire coureur sans licence --}}
                    <form action="{{ route('race.register', ['id' => $race->race_id]) }}" method="POST" class="space-y-7">
                        @csrf

                        {{-- PPS Number Field --}}
                        <div class="space-y-2">
                            <label for="numero_pps" class="block text-[#1e1e1e] text-[19.15px] font-normal leading-normal">
                                Numéro PPS
                            </label>
                            <input 
                                type="text" 
                                id="numero_pps" 
                                name="numero_pps" 
                                value="{{ old('numero_pps') }}"
                                placeholder="PABC123EFG4"
                                class="w-full px-4 py-3 border border-[#d9d9d9] rounded-lg text-[#1e1e1e] text-base focus:outline-none focus:ring-2 focus:ring-[#328132] focus:border-transparent @error('numero_pps') border-red-500 @enderror"
                            >
                            @error('numero_pps')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        {{-- Submit Button --}}
                        <div>
                            <button 
                                type="submit" 
                                class="w-full bg-[#3e2723] text-[#f5f5f5] text-[19.15px] font-normal py-[14.363px] px-4 rounded-lg hover:bg-[#2d1d19] transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-[#3e2723] focus:ring-offset-2"
                            >
                                Participer à la course et créer son équipe
                            </button>
                        </div>
                    </form>

                @elseif (auth()->user()->hasRole("Responsable Club") && auth()->user()->team($race->race_id)->isNotEmpty())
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
                                class="w-full px-4 py-3 border border-[#d9d9d9] rounded-lg text-[#1e1e1e] text-base focus:outline-none focus:ring-2 focus:ring-[#328132] focus:border-transparent @error('team_id') border-red-500 @enderror"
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
                                                class="w-5 h-5 text-[#328132] border-gray-300 rounded focus:ring-2 focus:ring-[#328132]"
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
                                    class="w-full bg-[#3e2723] text-[#f5f5f5] text-[19.15px] font-normal py-[14.363px] px-4 rounded-lg hover:bg-[#2d1d19] transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-[#3e2723] focus:ring-offset-2"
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
                    {{-- Cas par défaut --}}
                    <div class="text-center space-y-4">
                        <p class="text-gray-600">Vous êtes déjà inscrit ou vous n'avez pas les permissions nécessaires.</p>
                        <a 
                            href="{{ route('home') }}" 
                            class="inline-block bg-[#3e2723] text-[#f5f5f5] text-[19.15px] font-normal py-[14.363px] px-4 rounded-lg hover:bg-[#2d1d19] transition-colors duration-200"
                        >
                            Retour à l'accueil
                        </a>
                    </div>
                @endif
            @endauth
        </div>
    </main>
</div>
@endsection