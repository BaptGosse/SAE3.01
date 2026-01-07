@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-white relative">
    
    {{-- Sidebar left --}}
    <aside class="w-72 bg-[#fdf8f6] border-r border-gray-200 flex flex-col sticky top-16 h-[calc(100vh-64px)] shadow-sm z-10 hidden md:flex">
        <div class="p-6 flex-1 overflow-y-auto">
            <div class="bg-[#44843c] text-white p-4 rounded-xl font-bold text-center text-lg shadow-lg mb-10 tracking-tight">
                Dashboard Admin
            </div>

            <nav class="space-y-2">            
                <a href="{{ route('admin.dashboard', ['section' => 'clubs']) }}" 
                    class="flex items-center gap-4 px-4 py-3 rounded-lg transition-all {{ $section == 'clubs' ? 'bg-[#44843c] text-white font-bold shadow-md' : 'text-gray-600 hover:bg-[#e8f5e8] hover:text-[#44843c]' }}">
                    <span class="text-xl"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-plus-icon lucide-circle-plus"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg></span> Gestion des Clubs
                </a>
                
                <a href="{{ route('admin.dashboard', ['section' => 'users']) }}" 
                    class="flex items-center gap-4 px-4 py-3 rounded-lg transition-all {{ $section == 'users' ? 'bg-[#44843c] text-white font-bold shadow-md' : 'text-gray-600 hover:bg-[#e8f5e8] hover:text-[#44843c]' }}">
                    <span class="text-xl"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-icon lucide-user"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span> Gestion Utilisateurs
                </a>
            </nav>
        </div>
    </aside>

    {{-- Content right --}}
    <main class="flex-1 p-12 bg-white">
        <div class="mb-10">
            <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight"> Gestion Clubs</h1>
        </div>

        {{-- Succes alert --}}
        @if(session('status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 shadow-sm flex items-center gap-2">
                <span>✅</span> {{ session('status') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10" x-data="{ 
            search: '', 
            results: [], 
            selected: null,
            async findUsers() {
                if(this.search.length < 2) return this.results = [];
                const res = await fetch(`/api/teams/search-users?q=${this.search}`);
                this.results = await res.json();
            }
        }">
            {{-- Add Form --}}
            <div class="bg-[#fdf8f6] p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold mb-6 text-gray-700 flex items-center gap-2">
                    <span class="w-2 h-6 bg-[#44843c] rounded-full"></span> Ajouter un Club
                </h2>
                
                <form action="{{ route('admin.clubs.store') }}" method="POST" class="space-y-5">
                    @csrf
                    {{-- ID du responsable caché --}}
                    <input type="hidden" name="responsible_id" :value="selected ? selected.id : ''">

                    <div class="relative">
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Responsable *</label>
                        <input type="text" x-model="search" @input.debounce.300ms="findUsers()" 
                               class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#44843c] transition-all outline-none border" 
                               placeholder="Chercher par nom ou email...">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Nom du club *</label>
                        <input type="text" name="club_name" class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#44843c] transition-all outline-none border" placeholder="ex: Vik'azim" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="club_address" placeholder="Adresse *" class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#44843c] transition-all outline-none border" required>
                        <input type="text" name="club_postal_code" maxlength="5" placeholder="Code Postal *" class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#44843c] transition-all outline-none border" required>
                    </div>

                    <button type="submit" :disabled="!selected" class="w-full bg-[#44843c] text-white py-4 rounded-xl font-bold hover:bg-[#2d5c28] transition-all shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                        Enregistrer le Club
                    </button>
                </form>
            </div>

            {{-- Clubs List --}}
            <div class="bg-[#fdf8f6] p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold mb-6 text-gray-700">Liste des clubs</h2>
                <div class="space-y-4">
                    @forelse($clubs as $club)
                        <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                            <div>
                                <p class="font-bold text-gray-800 uppercase tracking-tight">{{ $club->club_name }}</p>
                                <p class="text-[14px] text-gray-500">{{ $club->club_address }} ({{ $club->club_postal_code }})</p>
                                <div class="mt-2 flex items-center gap-2">
                                    @if($club->owner)
                                        <p class="text-[14px] text-gray-600">
                                            Responsable : {{ $club->owner->user_firstname }} {{ $club->owner->user_name }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-400 italic text-center py-10">Aucun club enregistré pour le moment.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
</div>
@endsection