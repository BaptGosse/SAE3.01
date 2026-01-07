<header class="bg-[#44843c] flex justify-between items-center px-8 py-3 shadow-md">
    <div class="flex items-center">
        <a href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-12">
        </a>
    </div>

    <div class="flex items-center gap-4">
        @guest
            <a href="{{ route('login') }}" 
               class="bg-white text-gray-800 px-4 py-1.5 rounded-md font-medium hover:bg-gray-100 transition">
                Connexion
            </a>
            <a href="{{ route('register') }}" 
               class="bg-[#2d1b1b] text-white px-4 py-1.5 rounded-md font-medium hover:bg-black transition">
                S'inscrire
            </a>
        @endguest

        @auth
            <a href="{{ route('teams.index') }}"
               class="text-white font-medium hover:underline">
                Mes équipes
            </a>

            @if(auth()->user()->isRaceOrganizer())
                <a href="{{ route('my-races.index') }}"
                   class="text-white font-medium hover:underline">
                    Mes courses
                </a>
            @endif

            @if(auth()->check() && auth()->user()->isClubManager())
                <a href="{{ route('club.members.index') }}"
                   class="text-white font-medium hover:underline">
                    Gérer les membres du club
                </a>
            @endif
            <a href="{{ route('dashboard') }}">
                <div class="flex items-center gap-2 group cursor-default">
                    <span class="text-white font-medium group-hover:underline">Mon compte</span>
                    <div class="w-10 h-10 rounded-full border-2 border-white overflow-hidden">
                        <img src="{{ auth()->user()->avatar_url ?? asset('images/avatar.jpg') }}"
                             alt="Avatar" class="w-full h-full object-cover">
                    </div>
                </div>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="ml-4">
                @csrf
                <button type="submit" class="text-white text-sm opacity-80 hover:opacity-100">Se déconnecter</button>
            </form>
        @endauth
    </div>
</header>