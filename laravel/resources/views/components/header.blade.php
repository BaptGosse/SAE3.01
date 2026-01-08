<header class="bg-[#44843C] flex justify-between items-center px-8 py-3 shadow-md">
    <div class="flex items-center">
        <a href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-12">
        </a>
    </div>

    <div class="flex items-center gap-6">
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
            <a href="{{ route('teams.index') }}" class="text-white font-medium hover:underline">
                Mes équipes
            </a>

            @if(auth()->user()->isClubManager())
                <a href="{{ route('raids.index') }}" class="text-white font-medium hover:underline border-l border-white/30 pl-6">
                    Gestion raids
                </a>
            @endif

            @if(auth()->user()->isRaidOrganizer())
                <a href="{{ route('raids.organizer') }}" class="text-white font-medium hover:underline border-l border-white/30 pl-6">
                    Gestion sportive (Courses)
                </a>
            @endif

            @if(auth()->user()->isRaceOrganizer())
                <a href="{{ route('my-races.index') }}"
                   class="text-white font-medium hover:underline border-l border-white/30 pl-6">
                    Mes courses
                </a>
            @endif

            @if(auth()->check() && auth()->user()->isClubManager())
                <a href="{{ route('club.members.index') }}"
                   class="text-white font-medium hover:underline border-l border-white/30 pl-6">
                    Gestion du club
                </a>
            @endif

            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="text-white font-medium hover:underline border-l border-white/30 pl-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="inline mr-1">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                    </svg>
                    Administration
                </a>
            @endif

            <a href="{{ route('dashboard') }}">
                <div class="flex items-center gap-2 group cursor-default">
                    <span class="text-white font-medium hover:underline border-l border-white/30 pl-6">Mon compte</span>
                    <div class="w-10 h-10 rounded-full border-2 border-white overflow-hidden">
                        <img src="{{ auth()->user()->profile_photo_path ? asset('storage/' . auth()->user()->profile_photo_path) : asset('images/avatar.jpg') }}"
                             alt="Avatar"
                             class="w-full h-full object-cover"
                             onerror="this.src='{{ asset('images/default-user.jpg') }}';">

                    </div>
                </div>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="ml-2">

                @csrf
                <button type="submit" class="text-white font-medium hover:underline border-l border-white/30 pl-6"">
                    Déconnexion
                </button>
            </form>
        @endauth
    </div>
</header>
