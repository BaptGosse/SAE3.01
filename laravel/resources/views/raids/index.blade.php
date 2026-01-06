@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    
    {{-- Header --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Mes Raids</h1>
            <p class="text-gray-600 mt-1">Gérez les raids que vous avez créés</p>
        </div>
        <a href="{{ route('raids.create') }}" 
           class="bg-green-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-green-700 transition">
            ➕ Créer un nouveau raid
        </a>
    </div>

    {{-- Messages de succès --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Messages d'erreur --}}
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    {{-- Liste des raids --}}
    @forelse($raids as $raid)
        <div class="bg-white rounded-xl shadow-md overflow-hidden mb-4 hover:shadow-lg transition">
            <div class="flex">
                {{-- Image du raid --}}
                @if($raid->raid_image)
                    <div class="w-48 flex-shrink-0">
                        <img src="{{ asset('images/raids/' . $raid->raid_image) }}" 
                             alt="{{ $raid->raid_name }}"
                             class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="w-48 flex-shrink-0 bg-gray-200 flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                @endif

                {{-- Contenu du raid --}}
                <div class="flex-1 p-6">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h2 class="text-2xl font-bold text-gray-900">{{ $raid->raid_name }}</h2>
                                <span class="bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">
                                    {{ $raid->club->club_name }}
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4 mt-4 text-sm">
                                <div>
                                    <span class="text-gray-500">📍 Lieu :</span>
                                    <span class="font-medium">{{ $raid->raid_address ?? 'Non défini' }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500">📅 Date du raid :</span>
                                    <span class="font-medium">{{ $raid->raid_start->format('d/m/Y H:i') }} → {{ $raid->raid_end->format('d/m/Y H:i') }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500">✉️ Contact :</span>
                                    <span class="font-medium">{{ $raid->raid_contact_info }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500">📝 Inscriptions :</span>
                                    <span class="font-medium">{{ $raid->raid_start_insc->format('d/m/Y') }} → {{ $raid->raid_end_insc->format('d/m/Y') }}</span>
                                </div>
                                @if($raid->raid_website)
                                    <div class="col-span-2">
                                        <span class="text-gray-500">🌐 Site web :</span>
                                        <a href="{{ $raid->raid_website }}" target="_blank" class="text-blue-600 hover:underline">
                                            {{ $raid->raid_website }}
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <span class="text-gray-500 text-sm">Courses associées : </span>
                                <span class="font-bold text-gray-900">{{ $raid->races->count() }}</span>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex gap-2 ml-4">
                            <a href="{{ route('raids.edit', $raid) }}" 
                               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm font-medium">
                                ✏️ Modifier
                            </a>
                            <form action="{{ route('raids.destroy', $raid) }}" method="POST" 
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce raid ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition text-sm font-medium">
                                    🗑️ Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-gray-50 rounded-xl p-12 text-center">
            <div class="text-6xl mb-4">🏃</div>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Aucun raid créé</h3>
            <p class="text-gray-600 mb-6">Commencez par créer votre premier raid</p>
            <a href="{{ route('raids.create') }}" 
               class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-green-700 transition">
                Créer mon premier raid
            </a>
        </div>
    @endforelse

    {{-- Bouton retour --}}
    <div class="mt-8">
        <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900 transition">
            ← Retour à l'accueil
        </a>
    </div>

</div>
@endsection