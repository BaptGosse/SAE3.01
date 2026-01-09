@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    
    {{-- Header Section --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Mes Raids</h1>
            <p class="text-gray-600 mt-1">Gérez les raids que vous avez créés</p>
        </div>
        {{-- Link to the Create Form (mapped to RaidsController@create) --}}
        <a href="{{ route('raids.create') }}" 
           class="bg-green-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-green-700 transition flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-circle">
                <circle cx="12" cy="12" r="10"/>
                <path d="M8 12h8"/>
                <path d="M12 8v8"/>
            </svg>
            Créer un nouveau raid
        </a>
    </div>

    {{-- Flash Messages: Feedback from the controller (e.g., after creation or deletion) --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Main Loop: Iterates over the $raids collection. Falls back to @empty if collection is null/empty --}}
    @forelse($raids as $raid)
        <div class="bg-white rounded-xl shadow-md overflow-hidden mb-4 hover:shadow-lg transition">
            <div class="flex flex-col md:flex-row">
                
                {{-- Image Handling Logic --}}
                {{-- Checks if a custom image filename exists in the database --}}
                @if($raid->raid_image)
                    <div class="md:w-64 md:flex-shrink-0">
                        <img src="{{ asset('images/raids/' . $raid->raid_image) }}" 
                             alt="{{ $raid->raid_name }}"
                             class="w-full h-48 md:h-full object-cover">
                    </div>
                @else
                    {{-- Fallback: Displays a generic placeholder if no image is uploaded --}}
                    <div class="md:w-64 md:flex-shrink-0 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mountain-snow">
                            <path d="m8 3 4 8 5-5 5 15H2L8 3z"/>
                            <path d="M4.14 15.08c2.62-1.57 5.24-1.43 7.86.42 2.74 1.94 5.49 2 8.23.19"/>
                        </svg>
                    </div>
                @endif

                {{-- Raid Details Content --}}
                <div class="flex-1 p-6">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h2 class="text-2xl font-bold text-gray-900">{{ $raid->raid_name }}</h2>
                                {{-- Accessing related Club model via Eloquent relationship --}}
                                <span class="bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">
                                    {{ $raid->club->club_name }}
                                </span>
                            </div>
                            
                            {{-- Info Grid --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4 text-sm">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user text-gray-500">
                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                        <circle cx="12" cy="7" r="4"/>
                                    </svg>
                                    <span class="text-gray-500">Responsable :</span>
                                    <span class="font-medium">{{ $raid->organizer->user_firstname }} {{ $raid->organizer->user_name }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin text-gray-500">
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                        <circle cx="12" cy="10" r="3"/>
                                    </svg>
                                    <span class="text-gray-500">Lieu :</span>
                                    <span class="font-medium">{{ $raid->raid_address ?? 'Non défini' }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar text-gray-500">
                                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                                        <line x1="16" x2="16" y1="2" y2="6"/>
                                        <line x1="8" x2="8" y1="2" y2="6"/>
                                        <line x1="3" x2="21" y1="10" y2="10"/>
                                    </svg>
                                    <span class="text-gray-500">Date du raid :</span>
                                    {{-- Formatting Carbon date objects --}}
                                    <span class="font-medium">{{ $raid->raid_start->format('d/m/Y H:i') }} → {{ $raid->raid_end->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail text-gray-500">
                                        <rect width="20" height="16" x="2" y="4" rx="2"/>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                    </svg>
                                    <span class="text-gray-500">Contact :</span>
                                    <span class="font-medium">{{ $raid->club->club_contact_info ?? 'Non renseigné' }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-list text-gray-500">
                                        <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                                        <path d="M12 11h4"/>
                                        <path d="M12 16h4"/>
                                        <path d="M8 11h.01"/>
                                        <path d="M8 16h.01"/>
                                    </svg>
                                    <span class="text-gray-500">Inscriptions :</span>
                                    <span class="font-medium">{{ $raid->raid_start_insc->format('d/m/Y') }} → {{ $raid->raid_end_insc->format('d/m/Y') }}</span>
                                </div>
                                {{-- Display website link only if available in DB --}}
                                @if($raid->club->club_website)
                                    <div class="col-span-2 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-globe text-gray-500">
                                            <circle cx="12" cy="12" r="10"/>
                                            <line x1="2" x2="22" y1="12" y2="12"/>
                                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                                        </svg>
                                        <span class="text-gray-500">Site web :</span>
                                        <a href="{{ $raid->club->club_website }}" target="_blank" class="text-blue-600 hover:underline">
                                            {{ $raid->club->club_website }}
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-4 pt-4 border-t border-gray-200 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trophy text-gray-500">
                                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                                    <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                                    <path d="M4 22h16"/>
                                    <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                                    <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                                    <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                                </svg>
                                <span class="text-gray-500 text-sm">Courses associées : </span>
                                {{-- Counting related Race models --}}
                                <span class="font-bold text-gray-900">{{ $raid->races->count() }}</span>
                            </div>
                        </div>

                        {{-- Action Buttons (Edit / Delete) --}}
                        <div class="flex flex-col gap-2 ml-4">
                            <a href="{{ route('raids.edit', $raid) }}" 
                               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition text-sm font-medium flex items-center gap-2 whitespace-nowrap">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-pencil">
                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                    <path d="m15 5 4 4"/>
                                </svg>
                                Modifier
                            </a>
                            {{-- Delete Form: Method spoofing required for Resource Controllers --}}
                            <form action="{{ route('raids.destroy', $raid) }}" method="POST" 
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce raid ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="w-full bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition text-sm font-medium flex items-center gap-2 whitespace-nowrap">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash-2">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                        <line x1="10" x2="10" y1="11" y2="17"/>
                                        <line x1="14" x2="14" y1="11" y2="17"/>
                                    </svg>
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        {{-- Empty State: Displayed if the user hasn't created any raids yet --}}
        <div class="bg-gray-50 rounded-xl p-12 text-center">
            <div class="text-6xl mb-4">🏃</div>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Aucun raid créé</h3>
            <p class="text-gray-600 mb-6">Commencez par créer votre premier raid</p>
            <a href="{{ route('raids.create') }}" 
               class="inline-flex items-center gap-2 bg-green-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-green-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-circle">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M8 12h8"/>
                    <path d="M12 8v8"/>
                </svg>
                Créer mon premier raid
            </a>
        </div>
    @endforelse

    {{-- Footer Navigation --}}
    <div class="mt-8">
        <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900 transition inline-flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left">
                <path d="m12 19-7-7 7-7"/>
                <path d="M19 12H5"/>
            </svg>
            Retour à l'accueil
        </a>
    </div>

</div>
@endsection