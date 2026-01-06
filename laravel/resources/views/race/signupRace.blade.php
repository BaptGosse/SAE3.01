<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscription à la course</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
<div class="bg-white flex flex-col min-h-screen">
    {{-- Header --}}
    <header class="bg-[#328132] border-b border-[#d9d9d9] h-[140px] flex items-center px-8">
        <div class="container mx-auto flex items-center justify-between">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="block">
                <div class="w-[106px] h-[76.646px] rounded-full overflow-hidden shadow-lg">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-cover">
                </div>
            </a>

            {{-- Navigation --}}
            <nav class="flex-1 flex justify-end items-center">
                {{-- Espace pour navigation si nécessaire --}}
            </nav>

            {{-- User Account --}}
            <a class="flex items-center gap-3 cursor-pointer">
                <div class="w-10 h-10 rounded-full border border-black bg-white shadow-md overflow-hidden">
                    <img src="{{ asset('images/avatar.png') }}" alt="Avatar" class="w-full h-full object-cover">
                </div>
                <span class="text-white font-normal text-base">Mon compte</span>
            </a>
        </div>
    </header>

    {{-- Hero Form Section --}}
    <main class="bg-[#f5f5f5] flex-1 flex flex-col items-center justify-center px-6 py-20">
        {{-- Title --}}
        <div class="mb-8 text-center">
            <h1 class="text-[72px] font-bold text-[#3e2723] tracking-[-2.16px] leading-tight">
                Inscription à la course
            </h1>
        </div>

        {{-- Form Card --}}
        <div class="bg-white border border-[#d9d9d9] rounded-lg p-7 w-full max-w-[431px]">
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
                        S'inscrire à la course et créer son équipe
                    </button>
                </div>
            </form>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-[#d9d9d9] px-8 pt-8 pb-40">
        <div class="container mx-auto flex gap-4">
            {{-- Logo Section --}}
            <div class="flex flex-col gap-6 w-[262px]">
                
                {{-- Social Media Links --}}
                <div class="flex gap-4 items-center">
                    <a href="#" class="hover:opacity-80 transition-opacity">
                        <img src="{{ asset('images/x-logo.svg') }}" alt="X" class="w-6 h-6">
                    </a>
                    <a href="#" class="hover:opacity-80 transition-opacity">
                        <img src="{{ asset('images/instagram-logo.svg') }}" alt="Instagram" class="w-6 h-6">
                    </a>
                    <a href="#" class="hover:opacity-80 transition-opacity">
                        <img src="{{ asset('images/youtube-logo.svg') }}" alt="YouTube" class="w-6 h-6">
                    </a>
                    <a href="#" class="hover:opacity-80 transition-opacity">
                        <img src="{{ asset('images/linkedin-logo.svg') }}" alt="LinkedIn" class="w-6 h-6">
                    </a>
                </div>
            </div>

            {{-- Footer Links --}}
            <div class="flex gap-3 items-center justify-center flex-1">
                <a href="#" class="text-[#1e1e1e] text-base font-normal hover:underline">Blog</a>
                <a href="#" class="text-[#1e1e1e] text-base font-normal hover:underline">Best practices</a>
                <a href="#" class="text-[#1e1e1e] text-base font-normal hover:underline">Colors</a>
                <a href="#" class="text-[#1e1e1e] text-base font-normal hover:underline">Color wheel</a>
                <a href="#" class="text-[#1e1e1e] text-base font-normal hover:underline">Support</a>
                <a href="#" class="text-[#1e1e1e] text-base font-normal hover:underline">Developers</a>
                <a href="#" class="text-[#1e1e1e] text-base font-normal hover:underline">Resource library</a>
            </div>
        </div>
    </footer>
</div>
</body>
</html>