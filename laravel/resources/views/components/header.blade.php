<header class="bg-[#44843c] shadow-md sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-3">
            <!-- Logo -->
            <div class="flex items-center flex-shrink-0">
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 sm:h-12">
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-1">
                @guest
                    <a href="{{ route('login') }}"
                       class="bg-white text-gray-800 px-4 py-2 rounded-md font-medium hover:bg-gray-100 transition">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}"
                       class="bg-[#2d1b1b] text-white px-4 py-2 rounded-md font-medium hover:bg-black transition ml-2">
                        S'inscrire
                    </a>
                @endguest

                @auth
                    <!-- Mes inscriptions -->
                    <a href="{{ route('teams.index') }}"
                       class="text-white px-3 py-2 rounded-md font-medium hover:bg-white/10 transition">
                        Mes inscriptions
                    </a>

                    <!-- Administration (Admin/Site Manager) -->
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('race.admin.dashboard') }}"
                           class="text-white px-3 py-2 rounded-md font-medium hover:bg-white/10 transition">
                            Gestion du site
                        </a>
                        <a href="{{ route('admin.users-management') }}"
                           class="text-white px-3 py-2 rounded-md font-medium hover:bg-white/10 transition">
                            Gestion utilisateurs
                        </a>
                    @endif

                    <!-- Gestion raids (Club Manager) -->
                    @if(auth()->user()->isClubManager())
                        <a href="{{ route('raids.index') }}"
                           class="text-white px-3 py-2 rounded-md font-medium hover:bg-white/10 transition">
                            Gestion raids
                        </a>
                    @endif

                    <!-- Gestion des courses (Raid Organizer) -->
                    @if(auth()->user()->isRaidOrganizer())
                        <a href="{{ route('raids.organizer') }}"
                           class="text-white px-3 py-2 rounded-md font-medium hover:bg-white/10 transition">
                            Gestion des courses
                        </a>
                    @endif

                    <!-- Gestion courses (Race Organizer) -->
                    @if(auth()->user()->isRaceOrganizer())
                        <a href="{{ route('my-races.index') }}"
                           class="text-white px-3 py-2 rounded-md font-medium hover:bg-white/10 transition">
                            Gestion courses
                        </a>
                    @endif

                    <!-- Gestion du club (Club Manager) -->
                    @if(auth()->user()->isClubManager())
                        <a href="{{ route('club.members.index') }}"
                           class="text-white px-3 py-2 rounded-md font-medium hover:bg-white/10 transition">
                            Gestion du club
                        </a>
                    @endif

                    <!-- Séparateur -->
                    <div class="h-6 w-px bg-white/30 mx-2"></div>

                    <!-- Mon compte -->
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-2 text-white px-3 py-2 rounded-md font-medium hover:bg-white/10 transition">
                        <span>Mon compte</span>
                        <div class="w-8 h-8 rounded-full border-2 border-white overflow-hidden">
                            <img src="{{ auth()->user()->profile_photo_path ? asset('storage/' . auth()->user()->profile_photo_path) : asset('images/avatar.jpg') }}"
                                 alt="Avatar"
                                 class="w-full h-full object-cover"
                                 onerror="this.src='{{ asset('images/default-user.jpg') }}';">
                        </div>
                    </a>

                    <!-- Déconnexion -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="text-white px-3 py-2 rounded-md font-medium hover:bg-white/10 transition">
                            Déconnexion
                        </button>
                    </form>
                @endauth
            </nav>

            <!-- Mobile Menu Button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen"
                    class="lg:hidden text-white p-2 rounded-md hover:bg-white/10 transition">
                <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation -->
        <nav x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-1"
             class="lg:hidden border-t border-white/20 py-3 space-y-1">
            @guest
                <a href="{{ route('login') }}"
                   class="block text-white px-4 py-2 rounded-md font-medium hover:bg-white/10 transition">
                    Connexion
                </a>
                <a href="{{ route('register') }}"
                   class="block text-white px-4 py-2 rounded-md font-medium hover:bg-white/10 transition">
                    S'inscrire
                </a>
            @endguest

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
            @auth
            <a href="{{ route('dashboard') }}">
                <div class="flex items-center gap-2 group cursor-default">
                    <span class="text-white font-medium hover:underline border-l border-white/30 pl-6">Mon compte</span>
                    <div class="w-10 h-10 rounded-full border-2 border-white overflow-hidden">
                        <img src="{{ auth()->user()->profile_photo_path ? asset('storage/' . auth()->user()->profile_photo_path) : asset('images/avatar.jpg') }}"
                             alt="Avatar"
                             class="w-full h-full object-cover"
                             onerror="this.src='{{ asset('images/default-user.jpg') }}';">
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold truncate">{{ auth()->user()->user_firstname }} {{ auth()->user()->user_name }}</div>
                        <div class="text-xs text-white/70">Mon compte</div>
                    </div>
                </a>

                <div class="border-t border-white/20 my-2"></div>

                <!-- Mes inscriptions -->
                <a href="{{ route('teams.index') }}"
                   class="block text-white px-4 py-2 rounded-md font-medium hover:bg-white/10 transition">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span>Mes inscriptions</span>
                    </div>
                </a>

                @if(auth()->user()->isAdmin() || auth()->user()->isClubManager() || auth()->user()->isRaidOrganizer() || auth()->user()->isRaceOrganizer())
                    <div class="border-t border-white/20 my-2"></div>
                    <div class="px-4 py-2 text-xs font-semibold text-white/70 uppercase tracking-wider">
                        Gestion
                    </div>
                @endif

                <!-- Administration (Admin/Site Manager) -->
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('race.admin.dashboard') }}"
                       class="block text-white px-4 py-2 rounded-md font-medium hover:bg-white/10 transition">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Gestion du site</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.users-management') }}"
                       class="block text-white px-4 py-2 rounded-md font-medium hover:bg-white/10 transition">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <span>Gestion utilisateurs</span>
                        </div>
                    </a>
                @endif

                <!-- Gestion raids (Club Manager) -->
                @if(auth()->user()->isClubManager())
                    <a href="{{ route('raids.index') }}"
                       class="block text-white px-4 py-2 rounded-md font-medium hover:bg-white/10 transition">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                            <span>Gestion raids</span>
                        </div>
                    </a>
                @endif

                <!-- Gestion des courses (Raid Organizer) -->
                @if(auth()->user()->isRaidOrganizer())
                    <a href="{{ route('raids.organizer') }}"
                       class="block text-white px-4 py-2 rounded-md font-medium hover:bg-white/10 transition">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span>Gestion des courses</span>
                        </div>
                    </a>
                @endif

                <!-- Gestion courses (Race Organizer) -->
                @if(auth()->user()->isRaceOrganizer())
                    <a href="{{ route('my-races.index') }}"
                       class="block text-white px-4 py-2 rounded-md font-medium hover:bg-white/10 transition">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Gestion courses</span>
                        </div>
                    </a>
                @endif

                <!-- Gestion du club (Club Manager) -->
                @if(auth()->user()->isClubManager())
                    <a href="{{ route('club.members.index') }}"
                       class="block text-white px-4 py-2 rounded-md font-medium hover:bg-white/10 transition">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span>Gestion du club</span>
                        </div>
                    </a>
                @endif

                <div class="border-t border-white/20 my-2"></div>

                <!-- Déconnexion -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left text-white px-4 py-2 rounded-md font-medium hover:bg-white/10 transition">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Déconnexion</span>
                        </div>
                    </button>
                </form>
            @endauth
        </nav>
    </div>
</header>
