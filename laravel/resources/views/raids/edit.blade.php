@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8 max-w-4xl">
    
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Modifier le raid</h1>
        <p class="text-gray-600 mt-1">{{ $raid->raid_name }}</p>
    </div>

    <form action="{{ route('raids.update', $raid) }}" method="POST" class="bg-white rounded-xl shadow-md p-8">
        @csrf
        @method('PUT')

        {{-- Informations générales --}}
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 pb-2 border-b">Informations générales</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nom du raid --}}
                <div class="md:col-span-2">
                    <label for="raid_name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom du raid <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="raid_name" 
                           name="raid_name" 
                           value="{{ old('raid_name', $raid->raid_name) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_name') border-red-500 @enderror"
                           maxlength="32"
                           required>
                    @error('raid_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Club rattaché --}}
                <div class="md:col-span-2">
                    <label for="club_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Club rattaché <span class="text-red-500">*</span>
                    </label>
                    <select id="club_id" 
                            name="club_id" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('club_id') border-red-500 @enderror"
                            required>
                        <option value="">-- Sélectionnez un club --</option>
                        @foreach($clubs as $club)
                            <option value="{{ $club->club_id }}" {{ old('club_id', $raid->club_id) == $club->club_id ? 'selected' : '' }}>
                                {{ $club->club_name }} - {{ $club->club_address }}
                            </option>
                        @endforeach
                    </select>
                    @error('club_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Lieu du raid --}}
                <div class="md:col-span-2">
                    <label for="raid_address" class="block text-sm font-medium text-gray-700 mb-2">
                        Lieu du raid
                    </label>
                    <input type="text" 
                           id="raid_address" 
                           name="raid_address" 
                           value="{{ old('raid_address', $raid->raid_address) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_address') border-red-500 @enderror"
                           maxlength="64">
                    @error('raid_address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Dates --}}
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 pb-2 border-b">Dates</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Début inscriptions --}}
                <div>
                    <label for="raid_start_insc" class="block text-sm font-medium text-gray-700 mb-2">
                        Début des inscriptions <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="raid_start_insc" 
                           name="raid_start_insc" 
                           value="{{ old('raid_start_insc', $raid->raid_start_insc->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_start_insc') border-red-500 @enderror"
                           required>
                    @error('raid_start_insc')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Fin inscriptions --}}
                <div>
                    <label for="raid_end_insc" class="block text-sm font-medium text-gray-700 mb-2">
                        Fin des inscriptions <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="raid_end_insc" 
                           name="raid_end_insc" 
                           value="{{ old('raid_end_insc', $raid->raid_end_insc->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_end_insc') border-red-500 @enderror"
                           required>
                    @error('raid_end_insc')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Début du raid --}}
                <div>
                    <label for="raid_start" class="block text-sm font-medium text-gray-700 mb-2">
                        Début du raid <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="raid_start" 
                           name="raid_start" 
                           value="{{ old('raid_start', $raid->raid_start->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_start') border-red-500 @enderror"
                           required>
                    @error('raid_start')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Fin du raid --}}
                <div>
                    <label for="raid_end" class="block text-sm font-medium text-gray-700 mb-2">
                        Fin du raid <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           id="raid_end" 
                           name="raid_end" 
                           value="{{ old('raid_end', $raid->raid_end->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_end') border-red-500 @enderror"
                           required>
                    @error('raid_end')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Contact et informations complémentaires --}}
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 pb-2 border-b">Contact et informations</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Contact --}}
                <div class="md:col-span-2">
                    <label for="raid_contact_info" class="block text-sm font-medium text-gray-700 mb-2">
                        Contact (email ou téléphone) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="raid_contact_info" 
                           name="raid_contact_info" 
                           value="{{ old('raid_contact_info', $raid->raid_contact_info) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_contact_info') border-red-500 @enderror"
                           maxlength="64"
                           placeholder="contact@example.com ou 06 12 34 56 78"
                           required>
                    @error('raid_contact_info')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Site web --}}
                <div class="md:col-span-2">
                    <label for="raid_website" class="block text-sm font-medium text-gray-700 mb-2">
                        Site web
                    </label>
                    <input type="url" 
                           id="raid_website" 
                           name="raid_website" 
                           value="{{ old('raid_website', $raid->raid_website) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_website') border-red-500 @enderror"
                           maxlength="255"
                           placeholder="https://example.com">
                    @error('raid_website')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Illustration --}}
                <div class="md:col-span-2">
                    <label for="raid_image" class="block text-sm font-medium text-gray-700 mb-2">
                        Illustration (nom du fichier)
                    </label>
                    <input type="text" 
                           id="raid_image" 
                           name="raid_image" 
                           value="{{ old('raid_image', $raid->raid_image) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('raid_image') border-red-500 @enderror"
                           maxlength="255"
                           placeholder="raid-image.jpg">
                    <p class="text-gray-500 text-xs mt-1">Le fichier doit être placé dans le dossier public/images/</p>
                    @error('raid_image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Boutons d'action --}}
        <div class="flex justify-between items-center pt-6 border-t">
            <a href="{{ route('raids.index') }}" 
               class="text-gray-600 hover:text-gray-900 transition">
                ← Annuler
            </a>
            <button type="submit" 
                    class="bg-green-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-green-700 transition">
                Enregistrer les modifications
            </button>
        </div>
    </form>

</div>
@endsection