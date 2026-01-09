@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-white relative">
    
    {{-- Sidebar left --}}
    <aside class="w-72 bg-[#FDF8F6] border-r border-gray-200 flex flex-col sticky top-16 h-[calc(100vh-64px)] shadow-sm z-10 hidden md:flex">
        <div class="p-6 flex-1 overflow-y-auto">
            <div class="bg-[#44843C] text-white p-4 rounded-xl font-bold text-center text-lg shadow-lg mb-10 tracking-tight">
                Dashboard Admin
            </div>

            <nav class="space-y-2">
<<<<<<< HEAD
                <a href="{{ route('admin.dashboard') }}"
=======
                <a href="{{ route('admin.dashboard', ['section' => 'clubs']) }}"
>>>>>>> origin/stable
                    class="flex items-center gap-4 px-4 py-3 rounded-lg transition-all {{ $section == 'clubs' ? 'bg-[#44843C] text-white font-bold shadow-md' : 'text-gray-600 hover:bg-[#E8F5E9] hover:text-[#44843C]' }}">
                    <span class="text-xl"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-plus-icon lucide-circle-plus"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg></span> Gestion des Clubs
                </a>

                <a href="{{ route('admin.users-management') }}"
                    class="flex items-center gap-4 px-4 py-3 rounded-lg transition-all text-gray-600 hover:bg-[#E8F5E9] hover:text-[#44843C]">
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
            showResults: false,
            isSearching: false,
            async findUsers() {
                if(this.search.length < 2) {
                    this.results = [];
                    this.showResults = false;
                    return;
                }

                this.isSearching = true;
                try {
<<<<<<< HEAD
                    const res = await fetch(`{{ route('api.users.search') }}?q=${encodeURIComponent(this.search)}`, {
=======
                    const res = await fetch(`{{ route('admin.users.search') }}?q=${encodeURIComponent(this.search)}`, {
>>>>>>> origin/stable
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    if (!res.ok) {
                        console.error('HTTP error! status:', res.status);
                        this.results = [];
                        this.showResults = false;
                        return;
                    }

                    const data = await res.json();
                    this.results = Array.isArray(data) ? data : [];
                    this.showResults = true;
                    console.log('Résultats trouvés:', this.results.length);
                } catch (error) {
                    console.error('Erreur recherche utilisateurs:', error);
                    this.results = [];
                    this.showResults = false;
                } finally {
                    this.isSearching = false;
                }
            },
            selectUser(user) {
                this.selected = user;
                this.search = user.name;
                this.showResults = false;
                this.results = [];
            },
            clearSelection() {
                this.selected = null;
                this.search = '';
                this.showResults = false;
                this.results = [];
            }
        }">
            {{-- Add Form --}}
            <div class="bg-[#FDF8F6] p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold mb-6 text-gray-700 flex items-center gap-2">
                    <span class="w-2 h-6 bg-[#44843C] rounded-full"></span> Ajouter un Club
                </h2>
                
                <form action="{{ route('admin.clubs.store') }}" method="POST" class="space-y-5">
                    @csrf
                    {{-- ID du responsable caché --}}
                    <input type="hidden" name="responsible_id" :value="selected ? selected.id : ''">

                    <div class="relative">
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Responsable *</label>
                        <input type="text"
                               x-model="search"
                               @input.debounce.300ms="findUsers()"
                               @focus="if (search.length >= 2) findUsers()"
                               :readonly="selected !== null"
                               class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#44843c] transition-all outline-none border cursor-text"
                               placeholder="Chercher par nom ou email...">

                        <!-- Bouton pour effacer la sélection -->
                        <button type="button"
                                x-show="selected !== null"
                                @click="clearSelection()"
                                class="absolute right-3 top-10 text-gray-400 hover:text-gray-600 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>

                        <!-- Indicateur de chargement -->
                        <div x-show="isSearching" class="absolute right-3 top-10">
                            <svg class="animate-spin h-5 w-5 text-[#44843c]" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>

                        <!-- Résultats de recherche -->
                        <div x-show="showResults && results.length > 0 && !selected"
                             @click.away="showResults = false"
                             class="absolute z-20 w-full mt-1 bg-white border border-gray-300 rounded-xl shadow-lg max-h-60 overflow-y-auto">
                            <template x-for="user in results" :key="user.id">
                                <button type="button"
                                        @click="selectUser(user)"
                                        class="w-full px-4 py-3 text-left hover:bg-[#e8f5e8] border-b border-gray-100 last:border-0 cursor-pointer transition">
                                    <div class="font-medium text-gray-900" x-text="user.name"></div>
                                    <div class="text-sm text-gray-600" x-text="user.email"></div>
                                </button>
                            </template>
                        </div>

                        <!-- Message aucun résultat -->
                        <div x-show="showResults && results.length === 0 && !isSearching && search.length >= 2"
                             @click.away="showResults = false"
                             class="absolute z-20 w-full mt-1 bg-white border border-gray-300 rounded-xl shadow-lg p-4">
                            <p class="text-gray-500 text-sm text-center">Aucun utilisateur trouvé</p>
                        </div>

                        <!-- Message si utilisateur sélectionné -->
                        <p x-show="selected" class="text-xs text-green-600 mt-1 ml-1">
                            ✓ Responsable sélectionné
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Nom du club *</label>
                        <input type="text" name="club_name" class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#44843C] transition-all outline-none border" placeholder="ex: Vik'azim" required>
                    </div>

<<<<<<< HEAD
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Adresse *</label>
                        <input type="text" name="club_address" placeholder="Rue Anton Tchekhov" class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#44843C] transition-all outline-none border" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Code Postal *</label>
                        <input type="text" name="club_postal_code" placeholder="14123" class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#44843C] transition-all outline-none border" required>
=======
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="club_address" placeholder="Adresse *" class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#44843C] transition-all outline-none border" required>
                        <input type="text" name="club_postal_code" placeholder="Code Postal *" class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#44843C] transition-all outline-none border" required>
>>>>>>> origin/stable
                    </div>

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl">
                            <p class="font-semibold text-sm mb-2">Erreurs de validation:</p>
                            <ul class="list-disc list-inside text-sm space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <button type="submit" :disabled="!selected" class="w-full bg-[#44843C] text-white py-4 rounded-xl font-bold hover:bg-[#2D5C28] transition-all shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                        Enregistrer le Club
                    </button>
                </form>
            </div>

            {{-- Clubs List --}}
            <div class="bg-[#FDF8F6] p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold mb-6 text-gray-700">Liste des clubs</h2>
                <div class="space-y-4">
                    @forelse($clubs as $club)
<<<<<<< HEAD
                        <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                            
                            {{-- Club Informations --}}
=======
                        <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
>>>>>>> origin/stable
                            <div>
                                <p class="font-bold text-gray-800 uppercase tracking-tight">{{ $club->club_name }}</p>
                                <p class="text-[14px] text-gray-500">{{ $club->club_address }} ({{ $club->club_postal_code }})</p>
                                <div class="mt-2 flex items-center gap-2">
                                    @if($club->owner)
                                        <p class="text-[14px] text-gray-600">
<<<<<<< HEAD
                                            <span class="text-[#44843C] font-semibold">Responsable :</span> 
                                            {{ $club->owner->user_firstname }} {{ $club->owner->user_name }}
                                        </p>
                                    @else
                                        <p class="text-[14px] text-red-400 italic">Aucun responsable assigné</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Delete Button --}}
                            <div class="ml-4">
                                <form action="{{ route('admin.clubs.destroy', $club->club_id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer le club {{ $club->club_name }} ? Cette action est irréversible.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors group" title="Supprimer ce club">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="group-hover:scale-110 transition-transform">
                                            <path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>

                        </div>
                    @empty
                        <div class="text-center py-10 bg-white rounded-xl border border-dashed border-gray-300">
                            <p class="text-gray-400 italic">Aucun club enregistré pour le moment.</p>
                        </div>
=======
                                            Responsable : {{ $club->owner->user_firstname }} {{ $club->owner->user_name }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-400 italic text-center py-10">Aucun club enregistré pour le moment.</p>
>>>>>>> origin/stable
                    @endforelse
                </div>
            </div>
        </div>
    </main>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection