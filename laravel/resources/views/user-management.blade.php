@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-white relative">

    {{-- Sidebar left --}}
    {{-- Static sidebar navigation for desktop views. Hidden on mobile. --}}
    <aside class="w-72 bg-[#FDF8F6] border-r border-gray-200 flex flex-col sticky top-16 h-[calc(100vh-64px)] shadow-sm z-10 hidden md:flex">
        <div class="p-6 flex-1 overflow-y-auto">
            <div class="bg-[#44843C] text-white p-4 rounded-xl font-bold text-center text-lg shadow-lg mb-10 tracking-tight">
                Dashboard Admin
            </div>

            <nav class="space-y-2">
                {{-- Navigation links passing parameters to routes --}}
                <a href="{{ route('admin.dashboard', ['section' => 'clubs']) }}"
                    class="flex items-center gap-4 px-4 py-3 rounded-lg transition-all text-gray-600 hover:bg-[#E8F5E9] hover:text-[#44843C]">
                    <span class="text-xl"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-plus-icon lucide-circle-plus"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/></svg></span> Gestion des Clubs
                </a>

                <a href="{{ route('admin.users-management') }}"
                    class="flex items-center gap-4 px-4 py-3 rounded-lg transition-all bg-[#44843C] text-white font-bold shadow-md">
                    <span class="text-xl"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-icon lucide-user"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span> Gestion Utilisateurs
                </a>
            </nav>
        </div>
    </aside>

    {{-- Content right --}}
    <main class="flex-1 p-12 bg-white">
        {{-- Header --}}
        <div class="mb-10">
            <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Gestion des Utilisateurs</h1>
            <p class="text-gray-600 mt-2">Administration des utilisateurs et de leurs informations</p>
        </div>

        {{-- Toast Notification Container --}}
        {{-- This container is populated by JS when success/error events occur --}}
        <div id="toast-container" class="fixed top-6 right-6 z-[9999] space-y-4"></div>

        {{-- Blade Session Flash Messages --}}
        {{-- These hidden divs hold server-side messages that JS will grab to create toasts on page load --}}
        @if(session('success'))
            <div id="success-notification" class="hidden">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div id="error-notification" class="hidden">{{ session('error') }}</div>
        @endif

        {{-- Quick Statistics Dashboard --}}
        {{-- Uses Laravel Collection methods (count, filter) to compute stats on the fly from the $users variable --}}
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-6 border-l-4" style="border-color: #1976D2;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Utilisateurs</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $users->count() }}</p>
                    </div>
                    {{-- Icons omitted for brevity --}}
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #1976D2;">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 border-l-4" style="border-color: #D32F2F;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Administrateurs</p>
                        {{-- Filter: Count users where isAdmin() returns true --}}
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $users->filter(fn($u) => $u->isAdmin())->count() }}</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #D32F2F;">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 border-l-4" style="border-color: #FBC02D;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Gestionnaires Club</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $users->filter(fn($u) => $u->isClubManager())->count() }}</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #FBC02D;">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 border-l-4" style="border-color: #5D4037;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Organisateurs Raid</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $users->filter(fn($u) => $u->isRaidOrganizer())->count() }}</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #5D4037;">
                        <path d="m8 3 4 8 5-5 5 15H2L8 3z"/>
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 border-l-4" style="border-color: #44843C;">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Utilisateurs Licenciés</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $users->filter(fn($u) => $u->hasLicence())->count() }}</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #44843C;">
                        <rect width="20" height="16" x="2" y="4" rx="2"/>
                        <path d="M7 15h0M2 9.5h20"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- User List Table --}}
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full" id="usersTable">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            {{-- Sorting headers calling JS function sortTable(columnIndex) --}}
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition" onclick="sortTable(0)">
                                <div class="flex items-center gap-2">
                                    Utilisateur
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sort-icon">
                                        <path d="m7 15 5 5 5-5"/>
                                        <path d="m7 9 5-5 5 5"/>
                                    </svg>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition" onclick="sortTable(1)">
                                <div class="flex items-center gap-2">
                                    Email
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sort-icon">
                                        <path d="m7 15 5 5 5-5"/>
                                        <path d="m7 9 5-5 5 5"/>
                                    </svg>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition" onclick="sortTable(2)">
                                <div class="flex items-center gap-2">
                                    Téléphone
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sort-icon">
                                        <path d="m7 15 5 5 5-5"/>
                                        <path d="m7 9 5-5 5 5"/>
                                    </svg>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition" onclick="sortTable(3)">
                                <div class="flex items-center gap-2">
                                    Licencié
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sort-icon">
                                        <path d="m7 15 5 5 5-5"/>
                                        <path d="m7 9 5-5 5 5"/>
                                    </svg>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition" onclick="sortTable(4)">
                                <div class="flex items-center gap-2">
                                    Rôles
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sort-icon">
                                        <path d="m7 15 5 5 5-5"/>
                                        <path d="m7 9 5-5 5 5"/>
                                    </svg>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($users as $user)
                            {{-- Main row: Clicking toggles the detail view (toggleDetails) --}}
                            <tr class="hover:bg-gray-50 transition cursor-pointer" onclick="toggleDetails('user-{{ $user->user_id }}')">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        {{-- Generates User Avatar based on initials --}}
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br flex items-center justify-center text-white font-bold" style="background: linear-gradient(135deg, #44843C 0%, #1976D2 100%);">
                                            {{ strtoupper(substr($user->user_firstname, 0, 1)) }}{{ strtoupper(substr($user->user_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900">{{ $user->user_firstname }} {{ $user->user_name }}</div>
                                            <div class="text-sm text-gray-500">ID: {{ $user->user_id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                            <rect width="20" height="16" x="2" y="4" rx="2"/>
                                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                        </svg>
                                        <span class="text-sm">{{ $user->user_email }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2 text-gray-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                        </svg>
                                        <span class="text-sm">{{ $user->user_phone ?? 'Non renseigné' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($user->hasLicence())
                                        @php
                                            // Retrieval of the first license for display
                                            $firstMembership = $user->clubs->first();
                                            $licenseNumber = $firstMembership ? $firstMembership->pivot->memb_license_number : null;
                                        @endphp
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold text-white" style="background-color: #44843C;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                                </svg>
                                                Oui
                                            </span>
                                            @if($licenseNumber)
                                                <span class="text-xs text-gray-600 font-mono bg-gray-100 px-2 py-1 rounded">{{ $licenseNumber }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10"/>
                                                <line x1="15" x2="9" y1="9" y2="15"/>
                                                <line x1="9" x2="15" y1="9" y2="15"/>
                                            </svg>
                                            Non
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        @forelse($user->roles as $role)
                                            {{-- Dynamic coloring based on role ID --}}
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold text-white"
                                                style="background-color:
                                                @if($role->role_id === 1) #D32F2F
                                                @elseif($role->role_id === 2) #FBC02D
                                                @elseif($role->role_id === 3) #5D4037
                                                @elseif($role->role_id === 4) #1976D2
                                                @endif;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                                                </svg>
                                                {{ $role->role_name }}
                                            </span>
                                        @empty
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                                Aucun rôle
                                            </span>
                                        @endforelse
                                    </div>
                                </td>
                                {{-- Action Buttons: stopPropagation prevents opening the detail row when clicking a button --}}
                                <td class="px-6 py-4 text-center" onclick="event.stopPropagation()">
                                    <div class="flex gap-2 justify-center">
                                        <button
                                            onclick="openEditModal('{{ $user->user_id }}')"
                                            class="inline-flex items-center gap-2 text-white px-3 py-2 rounded-lg transition font-medium text-sm hover:opacity-90"
                                            style="background-color: #1976D2;"
                                            title="Modifier l'utilisateur">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                                <path d="m15 5 4 4"/>
                                            </svg>
                                        </button>
                                        {{-- Passes user roles as JSON to the modal to pre-check boxes --}}
                                        <button
                                            onclick="openRoleModal('{{ $user->user_id }}', '{{ $user->user_firstname }} {{ $user->user_name }}', {{ $user->roles->pluck('role_id')->toJson() }})"
                                            class="inline-flex items-center gap-2 text-white px-3 py-2 rounded-lg transition font-medium text-sm hover:opacity-90"
                                            style="background-color: #44843C;"
                                            title="Gérer les rôles">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                                            </svg>
                                            Rôles
                                        </button>
                                        <button
                                            onclick="confirmDelete('{{ $user->user_id }}', '{{ $user->user_firstname }} {{ $user->user_name }}')"
                                            class="inline-flex items-center justify-center text-white p-2 rounded-lg transition hover:opacity-90"
                                            style="background-color: #D32F2F;"
                                            title="Supprimer le compte">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18"/>
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                                <line x1="10" x2="10" y1="11" y2="17"/>
                                                <line x1="14" x2="14" y1="11" y2="17"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Hidden Detail Row: Revealed via JS toggleDetails() --}}
                            <tr id="user-{{ $user->user_id }}" class="hidden bg-gray-50">
                                <td colspan="6" class="px-6 py-6">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        {{-- Section 1: Personal Info --}}
                                        <div class="bg-white rounded-lg p-5 shadow-sm border border-gray-200">
                                            <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2 pb-3 border-b" style="border-color: #1976D2;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #1976D2;">
                                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                                    <circle cx="9" cy="7" r="4"/>
                                                </svg>
                                                Informations Personnelles
                                            </h4>
                                            <dl class="space-y-3 text-sm">
                                                <div class="flex justify-between">
                                                    <dt class="text-gray-600">Date de naissance :</dt>
                                                    <dd class="font-medium text-gray-900">{{ $user->user_birth_date ? $user->user_birth_date->format('d/m/Y') : 'Non renseignée' }}</dd>
                                                </div>
                                                <div class="flex justify-between">
                                                    <dt class="text-gray-600">Adresse :</dt>
                                                    <dd class="font-medium text-gray-900 text-right">{{ $user->user_address ?? 'Non renseignée' }}</dd>
                                                </div>
                                                {{-- Other address fields omitted for brevity --}}
                                                <div class="flex justify-between">
                                                    <dt class="text-gray-600">Ville :</dt>
                                                    <dd class="font-medium text-gray-900">{{ $user->user_city ?? 'Non renseignée' }}</dd>
                                                </div>
                                                <div class="flex justify-between">
                                                    <dt class="text-gray-600">Code postal :</dt>
                                                    <dd class="font-medium text-gray-900">{{ $user->user_postal_code ?? 'Non renseigné' }}</dd>
                                                </div>
                                                <div class="flex justify-between">
                                                    <dt class="text-gray-600">Pays :</dt>
                                                    <dd class="font-medium text-gray-900">{{ $user->user_country ?? 'Non renseigné' }}</dd>
                                                </div>
                                            </dl>
                                        </div>

                                        {{-- Section 2: Account & Stats --}}
                                        <div class="bg-white rounded-lg p-5 shadow-sm border border-gray-200">
                                            <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2 pb-3 border-b" style="border-color: #44843C;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #44843C;">
                                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                                    <circle cx="9" cy="7" r="4"/>
                                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                                </svg>
                                                Informations Compte
                                            </h4>
                                            <dl class="space-y-3 text-sm">
                                                <div class="flex justify-between">
                                                    <dt class="text-gray-600">Membre depuis :</dt>
                                                    <dd class="font-medium text-gray-900">{{ $user->created_at ? $user->created_at->format('d/m/Y') : 'N/A' }}</dd>
                                                </div>
                                                <div class="flex justify-between">
                                                    <dt class="text-gray-600">Dernière MAJ :</dt>
                                                    <dd class="font-medium text-gray-900">{{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : 'N/A' }}</dd>
                                                </div>
                                                <div class="flex justify-between">
                                                    <dt class="text-gray-600">Numéro PPS :</dt>
                                                    <dd class="font-medium">
                                                        @if($user->user_medical_doc_path)
                                                            <span class="font-mono font-bold px-2 py-1 rounded text-xs" style="background-color: #44843C; color: white;">
                                                                {{ $user->user_medical_doc_path }}
                                                            </span>
                                                        @else
                                                            <span class="text-white px-2 py-1 rounded text-xs" style="background-color: #FBC02D;">✗ Non renseigné</span>
                                                        @endif
                                                    </dd>
                                                </div>
                                                <div class="flex justify-between">
                                                    <dt class="text-gray-600">Équipes participantes :</dt>
                                                    <dd class="font-medium text-gray-900">{{ $user->teams->count() }}</dd>
                                                </div>
                                                <div class="flex justify-between">
                                                    <dt class="text-gray-600">Équipes responsables :</dt>
                                                    <dd class="font-medium text-gray-900">{{ $user->captainedTeams->count() }}</dd>
                                                </div>
                                            </dl>
                                        </div>

                                        {{-- Section 3: Clubs & Memberships --}}
                                        <div class="bg-white rounded-lg p-5 shadow-sm border border-gray-200">
                                            <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2 pb-3 border-b" style="border-color: #5D4037;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #5D4037;">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                                                    <path d="M2 12h20"/>
                                                </svg>
                                                Clubs & Licences
                                            </h4>
                                            @if($user->clubs->count() > 0)
                                                <div class="space-y-3">
                                                    @foreach($user->clubs as $club)
                                                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                                                            <div class="font-bold text-gray-900 mb-1 flex items-center gap-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #5D4037;">
                                                                    <circle cx="12" cy="12" r="10"/>
                                                                </svg>
                                                                {{ $club->club_name }}
                                                            </div>
                                                            @if($club->pivot->memb_license_number)
                                                                <div class="text-xs text-gray-600 flex items-center gap-2 mt-2">
                                                                    <span class="text-gray-500">Licence :</span>
                                                                    <span class="font-mono font-bold px-2 py-1 rounded" style="background-color: #44843C; color: white;">
                                                                        {{ $club->pivot->memb_license_number }}
                                                                    </span>
                                                                </div>
                                                            @endif
                                                            <div class="text-xs flex items-center gap-2 mt-2">
                                                                <span class="text-gray-500">Statut :</span>
                                                                @if($club->pivot->validated_status == 1)
                                                                    <span class="px-2 py-1 rounded font-medium" style="background-color: #E8F5E9; color: #44843C;">
                                                                        ✓ Validé
                                                                    </span>
                                                                @else
                                                                    <span class="px-2 py-1 rounded font-medium" style="background-color: #FFF9E5; color: #F57C00;">
                                                                        ⏳ En attente de validation
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div class="text-center py-6 text-gray-500">
                                                    {{-- Empty state icon --}}
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto mb-2 text-gray-400">
                                                        <circle cx="12" cy="12" r="10"/>
                                                        <line x1="15" x2="9" y1="9" y2="15"/>
                                                        <line x1="9" x2="15" y1="9" y2="15"/>
                                                    </svg>
                                                    <p class="text-sm">Aucun club</p>
                                                </div>
                                            @endif

                                            {{-- Display clubs owned/managed by the user --}}
                                            @if($user->ownedClubs->count() > 0)
                                                <div class="mt-4 pt-4 border-t border-gray-200">
                                                    <p class="text-xs font-bold text-gray-700 mb-2">Clubs dont il est le responsable :</p>
                                                    <div class="space-y-2">
                                                        @foreach($user->ownedClubs as $ownedClub)
                                                            <div class="text-xs px-3 py-2 rounded" style="background-color: #FBC02D; color: #5D4037;">
                                                                <strong>{{ $ownedClub->club_name }}</strong>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    {{-- 
        MODALS SECTION 
        All modals are hidden by default ('hidden' class) and toggled via JS 
    --}}

    {{-- Edit User Modal --}}
    <div id="editModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50" onclick="closeEditModal()">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between p-6 border-b border-gray-200 sticky top-0 bg-white">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #1976D2;">
                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                        <path d="m15 5 4 4"/>
                    </svg>
                    <h3 class="text-xl font-bold text-gray-900">Modifier l'utilisateur</h3>
                </div>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" x2="6" y1="6" y2="18"/>
                        <line x1="6" x2="18" y1="6" y2="18"/>
                    </svg>
                </button>
            </div>

            <form id="editForm" method="POST" action="">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-6">
                    {{-- Input fields for basic info --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Prénom</label>
                            <input type="text" name="user_firstname" id="edit_user_firstname" required
                                class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nom</label>
                            <input type="text" name="user_name" id="edit_user_name" required
                                class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                    {{-- Other fields (Email, Phone, Address) omitted for brevity --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                        <input type="email" name="user_email" id="edit_user_email" required
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Téléphone</label>
                        <input type="tel" name="user_phone" id="edit_user_phone" maxlength="10" pattern="0[0-9]{9}"
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500"
                            placeholder="Ex: 0612345678">
                        <p class="text-xs text-gray-500 mt-1">10 chiffres, doit commencer par 0</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Adresse</label>
                        <input type="text" name="user_address" id="edit_user_address"
                            class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Ville</label>
                            <input type="text" name="user_city" id="edit_user_city"
                                class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Code postal</label>
                            <input type="text" name="user_postal_code" id="edit_user_postal_code"
                                class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Pays</label>
                            <input type="text" name="user_country" id="edit_user_country"
                                class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-6 mt-2">
                        <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #44843C;">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="M7 15h0M2 9.5h20"/>
                            </svg>
                            Informations Sportives
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    Numéro PPS
                                    <span class="text-xs font-normal text-gray-500">(Présentation Préalable à la Santé)</span>
                                </label>
                                <input type="text" name="user_medical_doc_path" id="edit_user_medical_doc_path"
                                    placeholder="Ex: PPS123456"
                                    class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                                <p class="text-xs text-gray-500 mt-1">Laissez vide si non applicable</p>
                            </div>
                        </div>
                    </div>

                    {{-- Club Management Section inside the Edit Modal --}}
                    <div class="border-t border-gray-200 pt-6 mt-2">
                        <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #5D4037;">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                            Gestion des Clubs
                        </h4>

                        {{-- Populated by JS loadUserClubs() --}}
                        <div id="userClubsList" class="space-y-3 mb-4"></div>

                        <button type="button" onclick="showAddClubForm()"
                            class="w-full px-4 py-3 border-2 rounded-lg font-bold transition flex items-center justify-center gap-2"
                            style="border-color: #44843C; color: #44843C; hover:background-color: #F1F8E9;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"/>
                                <path d="M12 5v14"/>
                            </svg>
                            Ajouter un club
                        </button>

                        {{-- Hidden sub-form to add a new club --}}
                        <div id="addClubForm" class="hidden mt-4 p-4 border-2 border-gray-200 rounded-lg" style="background-color: #F9F9F9;">
                            <h5 class="font-bold text-gray-900 mb-3">Ajouter un nouveau club</h5>

                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Sélectionner un club *</label>
                                    <select id="new_club_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-offset-2 focus:outline-none">
                                        <option value="">-- Sélectionner un club --</option>
                                        @foreach($clubs as $club)
                                            <option value="{{ $club->club_id }}">{{ $club->club_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Numéro de Licence *</label>
                                    <input type="text" id="edit_memb_license_number"
                                        placeholder="Ex: 123456"
                                        class="w-full border-2 border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
                                    <p class="text-xs text-gray-500 mt-1">Le numéro de licence sera associé à ce club</p>
                                </div>

                                <div class="flex gap-2">
                                    <button type="button" onclick="hideAddClubForm()"
                                        class="flex-1 px-3 py-2 border-2 border-gray-300 text-gray-700 rounded-lg font-bold hover:bg-gray-100 transition">
                                        Annuler
                                    </button>
                                    {{-- Triggers a separate form submission via JS --}}
                                    <button type="button" onclick="addClubToUser()"
                                        class="flex-1 px-3 py-2 text-white rounded-lg font-bold hover:opacity-90 transition"
                                        style="background-color: #44843C;">
                                        Ajouter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 p-6 bg-gray-50 rounded-b-xl sticky bottom-0">
                    <button type="button" onclick="closeEditModal()"
                        class="flex-1 px-4 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-bold hover:bg-gray-100 transition">
                        Annuler
                    </button>
                    <button type="submit"
                        class="flex-1 px-4 py-3 text-white rounded-lg font-bold hover:opacity-90 transition"
                        style="background-color: #1976D2;">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Role Management Modal --}}
    <div id="roleModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50" onclick="closeRoleModal()">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #44843C;">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                    </svg>
                    <h3 class="text-xl font-bold text-gray-900">Attribuer des rôles</h3>
                </div>
                <button onclick="closeRoleModal()" class="text-gray-400 hover:text-gray-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" x2="6" y1="6" y2="18"/>
                        <line x1="6" x2="18" y1="6" y2="18"/>
                    </svg>
                </button>
            </div>

            <form id="roleForm" method="POST" action="">
                @csrf
                @method('PUT')

                <div class="p-6">
                    <div class="rounded-lg p-4 mb-6" style="background-color: #E8F5E9;">
                        <p class="text-sm text-gray-700">
                            <span class="font-bold">Utilisateur :</span>
                            <span id="modalUserName" style="color: #44843C;"></span>
                        </p>
                    </div>

                    <p class="text-sm text-gray-600 mb-4">Sélectionnez les rôles à attribuer à cet utilisateur :</p>

                    <div class="space-y-3">
                        @foreach($roles as $role)
                            @if(in_array($role->role_id, [1, 2, 5]))
                                @if($role->role_id === 2)
                                    {{-- Special logic for "Club Manager" (ID 2): Requires selecting a specific club --}}
                                    <div class="border-2 border-gray-200 rounded-lg p-4 hover:border-gray-400 transition hover:shadow-sm">
                                        <label class="flex items-center gap-3 cursor-pointer">
                                            <input type="checkbox" name="roles[]" value="{{ $role->role_id }}" id="role_club_manager"
                                                class="w-5 h-5 border-gray-300 rounded focus:ring-2"
                                                style="color: #FBC02D;"
                                                onchange="toggleClubManagerOptions()">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #FBC02D;">
                                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                                                    </svg>
                                                    <span class="font-bold text-gray-900">{{ $role->role_name }}</span>
                                                </div>
                                            </div>
                                        </label>
                                        {{-- Hidden dropdown, shown if Club Manager checkbox is checked --}}
                                        <div id="club_manager_options" class="hidden mt-4 pl-8 space-y-3">
                                            <div>
                                                <label class="block text-sm font-bold text-gray-700 mb-2">Sélectionnez le club à gérer :</label>
                                                <select id="selected_club_id" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-yellow-500" onchange="checkClubManager()">
                                                    <option value="">-- Sélectionner un club --</option>
                                                    @foreach($clubs as $club)
                                                        <option value="{{ $club->club_id }}" data-owner-id="{{ $club->user_id }}" data-owner-name="{{ $club->owner ? $club->owner->user_firstname . ' ' . $club->owner->user_name : 'Aucun' }}">
                                                            {{ $club->club_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            {{-- Warning if replacing an existing owner --}}
                                            <div id="club_replacement_info" class="hidden p-3 rounded-lg" style="background-color: #FFF9E5; border: 2px solid #FBC02D;">
                                                <p class="text-sm font-bold text-gray-900 mb-1">⚠️ Remplacement de responsable</p>
                                                <p class="text-xs text-gray-700">
                                                    Le responsable actuel <strong id="current_owner_name"></strong> perdra son rôle de responsable et deviendra membre du club.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    {{-- Standard roles (Admin, Runner, etc.) --}}
                                    <label class="flex items-center gap-3 p-4 border-2 border-gray-200 rounded-lg hover:border-gray-400 transition cursor-pointer hover:shadow-sm">
                                        <input type="checkbox" name="roles[]" value="{{ $role->role_id }}"
                                            class="w-5 h-5 border-gray-300 rounded focus:ring-2"
                                            style="color: @if($role->role_id === 1) #D32F2F @else #44843C @endif;">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    style="color: @if($role->role_id === 1) #D32F2F @else #44843C @endif;">
                                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                                                </svg>
                                                <span class="font-bold text-gray-900">{{ $role->role_name }}</span>
                                            </div>
                                        </div>
                                    </label>
                                @endif
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-3 p-6 bg-gray-50 rounded-b-xl">
                    <button type="button" onclick="closeRoleModal()"
                        class="flex-1 px-4 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-bold hover:bg-gray-100 transition">
                        Annuler
                    </button>
                    <button type="button" onclick="submitRoleForm()"
                        class="flex-1 px-4 py-3 text-white rounded-lg font-bold hover:opacity-90 transition"
                        style="background-color: #44843C;">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Hidden form for delete actions (populated dynamically by JS) --}}
    <form id="deleteForm" method="POST" action="" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    {{-- 
        Confirm Delete Modal 
        Standard confirmation when user has no complex responsibilities 
    --}}
    <div id="confirmDeleteModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" onclick="closeConfirmDeleteModal()">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all" onclick="event.stopPropagation()">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center" style="background-color: #FFEBEE;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #D32F2F;">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                            <line x1="12" x2="12" y1="9" y2="13"/>
                            <line x1="12" x2="12.01" y1="17" y2="17"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900">Confirmer la suppression</h3>
                        <p class="text-sm text-gray-500 mt-1">Cette action est irréversible</p>
                    </div>
                    <button onclick="closeConfirmDeleteModal()" class="text-gray-400 hover:text-gray-600 transition p-2 hover:bg-gray-100 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" x2="6" y1="6" y2="18"/>
                            <line x1="6" x2="18" y1="6" y2="18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <p class="text-gray-700 leading-relaxed">
                    Êtes-vous sûr de vouloir supprimer le compte de <span id="confirmDeleteUserName" class="font-bold text-gray-900"></span> ?
                </p>
                <div class="mt-4 p-4 rounded-lg" style="background-color: #FFF9E5; border-left: 4px solid #FBC02D;">
                    <p class="text-sm" style="color: #F57C00;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="inline mr-1">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" x2="12" y1="8" y2="12"/>
                            <line x1="12" x2="12.01" y1="16" y2="16"/>
                        </svg>
                        Toutes les données associées à cet utilisateur seront définitivement supprimées.
                    </p>
                </div>
            </div>

            <div class="p-6 bg-gray-50 rounded-b-2xl flex gap-3">
                <button type="button" onclick="closeConfirmDeleteModal()"
                    class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-100 transition">
                    Annuler
                </button>
                <button type="button" onclick="executeDelete()"
                    class="flex-1 px-6 py-3 text-white rounded-xl font-bold hover:opacity-90 transition flex items-center justify-center gap-2"
                    style="background-color: #D32F2F;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18"/>
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                    </svg>
                    Supprimer
                </button>
            </div>
        </div>
    </div>

    {{-- 
        Replacement Modal (Deletion)
        Shows up if user deletion is requested BUT the user manages a club/raid.
        Forces admin to pick a replacement before deleting.
    --}}
    <div id="replacementModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" onclick="closeReplacementModal()">

        {{-- Added max-height and flex-col for scrollable inner content --}}
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl transform transition-all max-h-[90vh] flex flex-col" onclick="event.stopPropagation()">

            <div class="p-6 border-b border-gray-100 flex-shrink-0">
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center" style="background-color: #FFF3E0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #F57C00;">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900">Désigner un remplaçant</h3>
                        <p class="text-sm text-gray-500 mt-1">Cet utilisateur a des responsabilités</p>
                    </div>
                    <button onclick="closeReplacementModal()" class="text-gray-400 hover:text-gray-600 transition p-2 hover:bg-gray-100 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" x2="6" y1="6" y2="18"/>
                            <line x1="6" x2="18" y1="6" y2="18"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Scrollable content area --}}
            <div class="p-6 overflow-y-auto">
                <p class="text-gray-700 leading-relaxed mb-4">
                    <span id="replacementUserName" class="font-bold text-gray-900"></span> est responsable de :
                </p>

                {{-- Populated by JS showReplacementModal() --}}
                <div id="responsibilitiesList" class="space-y-3 mb-6"></div>

                <div class="mt-6 p-4 rounded-lg border-2 border-yellow-200" style="background-color: #FFF9E5;">
                    <p class="text-sm font-medium text-gray-900 mb-3">Sélectionnez un remplaçant pour chaque responsabilité :</p>

                    <div id="replacementSelectors" class="space-y-4"></div>
                </div>

                <div class="mt-4 p-4 rounded-lg" style="background-color: #FFEBEE; border-left: 4px solid #D32F2F;">
                    <p class="text-sm" style="color: #C62828;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="inline mr-1">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" x2="12" y1="8" y2="12"/>
                            <line x1="12" x2="12.01" y1="16" y2="16"/>
                        </svg>
                        Les remplaçants recevront automatiquement les rôles correspondants.
                    </p>
                </div>
            </div>

            <div class="p-6 bg-gray-50 rounded-b-2xl flex gap-3 flex-shrink-0">
                <button type="button" onclick="closeReplacementModal()"
                    class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-100 transition">
                    Annuler
                </button>
                <button type="button" onclick="executeDeleteWithReplacement()"
                    class="flex-1 px-6 py-3 text-white rounded-xl font-bold hover:opacity-90 transition flex items-center justify-center gap-2"
                    style="background-color: #D32F2F;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18"/>
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                    </svg>
                    Confirmer et supprimer
                </button>
            </div>
        </div>
    </div>

    {{-- Confirm Remove Club Modal (Simple confirmation) --}}
    <div id="confirmRemoveClubModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" onclick="closeConfirmRemoveClubModal()">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all" onclick="event.stopPropagation()">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center" style="background-color: #FFF3E0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #F57C00;">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" x2="12" y1="8" y2="12"/>
                            <line x1="12" x2="12.01" y1="16" y2="16"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900">Retirer du club</h3>
                        <p class="text-sm text-gray-500 mt-1">Confirmer l'action</p>
                    </div>
                    <button onclick="closeConfirmRemoveClubModal()" class="text-gray-400 hover:text-gray-600 transition p-2 hover:bg-gray-100 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" x2="6" y1="6" y2="18"/>
                            <line x1="6" x2="18" y1="6" y2="18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <p class="text-gray-700 leading-relaxed">
                    Êtes-vous sûr de vouloir retirer cet utilisateur du club <span id="confirmRemoveClubName" class="font-bold text-gray-900"></span> ?
                </p>
            </div>

            <div class="p-6 bg-gray-50 rounded-b-2xl flex gap-3">
                <button type="button" onclick="closeConfirmRemoveClubModal()"
                    class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-100 transition">
                    Annuler
                </button>
                <button type="button" onclick="executeRemoveClub()"
                    class="flex-1 px-6 py-3 text-white rounded-xl font-bold hover:opacity-90 transition flex items-center justify-center gap-2"
                    style="background-color: #D32F2F;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18"/>
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                    </svg>
                    Retirer
                </button>
            </div>
        </div>
    </div>

    {{-- 
        Replacement Modal (Role Removal)
        Triggers when a "Club Manager" role is removed from a user, forcing designation of a new manager.
    --}}
    <div id="clubRoleReplacementModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" onclick="closeClubRoleReplacementModal()">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl transform transition-all max-h-[85vh] flex flex-col" onclick="event.stopPropagation()">
            <div class="p-6 border-b border-gray-100 flex-shrink-0">
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center" style="background-color: #FFF3E0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #F57C00;">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" x2="12" y1="8" y2="12"/>
                            <line x1="12" x2="12.01" y1="16" y2="16"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900">Remplacer les responsables</h3>
                        <p class="text-sm text-gray-500 mt-1">Attribuer de nouveaux responsables</p>
                    </div>
                    <button onclick="closeClubRoleReplacementModal()" class="text-gray-400 hover:text-gray-600 transition p-2 hover:bg-gray-100 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" x2="6" y1="6" y2="18"/>
                            <line x1="6" x2="18" y1="6" y2="18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="p-6 overflow-y-auto">
                <p class="text-gray-700 leading-relaxed mb-4">
                    <span id="clubRoleReplacementUserName" class="font-bold text-gray-900"></span> est responsable de clubs. Sélectionnez un remplaçant pour chaque club :
                </p>

                <div id="clubRoleReplacementList" class="space-y-4 mb-6"></div>

                <div class="mt-4 p-4 rounded-lg" style="background-color: #E8F5E9; border-left: 4px solid #44843C;">
                    <p class="text-sm" style="color: #2D5C28;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="inline mr-1">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" x2="12" y1="8" y2="12"/>
                            <line x1="12" x2="12.01" y1="16" y2="16"/>
                        </svg>
                        Les remplaçants recevront automatiquement le rôle de responsable de club.
                    </p>
                </div>
            </div>

            <div class="p-6 bg-gray-50 rounded-b-2xl flex gap-3 flex-shrink-0">
                <button type="button" onclick="closeClubRoleReplacementModal()"
                    class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-100 transition">
                    Annuler
                </button>
                <button type="button" onclick="executeRoleChangeWithReplacement()"
                    class="flex-1 px-6 py-3 text-white rounded-xl font-bold hover:opacity-90 transition flex items-center justify-center gap-2"
                    style="background-color: #44843C;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6L9 17l-5-5"/>
                    </svg>
                    Confirmer les remplacements
                </button>
            </div>
        </div>
    </div>

        <div class="mt-8">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900 transition flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 19-7-7 7-7"/>
                    <path d="M19 12H5"/>
                </svg>
                Retour à l'accueil
            </a>
        </div>
    </main>
</div>

<script>
// Global sorting direction state
let sortDirection = {};

/**
 * Sorts the main table by column index.
 * Handles strings, numbers, and boolean states (Oui/Non).
 * Also includes custom logic for role hierarchy sorting.
 */
function sortTable(columnIndex) {
    const table = document.getElementById('usersTable');
    const tbody = table.querySelector('tbody');
    // Filter out detail rows (ids starting with user-)
    const rows = Array.from(tbody.querySelectorAll('tr')).filter(row => !row.id.startsWith('user-'));

    if (!sortDirection[columnIndex]) {
        sortDirection[columnIndex] = 'asc';
    } else {
        sortDirection[columnIndex] = sortDirection[columnIndex] === 'asc' ? 'desc' : 'asc';
    }

    const direction = sortDirection[columnIndex];

    rows.sort((a, b) => {
        let aValue, bValue;

        switch(columnIndex) {
            case 0: // Name
                aValue = a.cells[columnIndex].querySelector('.font-bold').textContent.trim();
                bValue = b.cells[columnIndex].querySelector('.font-bold').textContent.trim();
                break;
            case 1: // Email
            case 2: // Phone
                aValue = a.cells[columnIndex].querySelector('span.text-sm').textContent.trim();
                bValue = b.cells[columnIndex].querySelector('span.text-sm').textContent.trim();
                break;
            case 3: // License (Oui/Non) -> converted to 1/0
                aValue = a.cells[columnIndex].textContent.trim().includes('Oui') ? 1 : 0;
                bValue = b.cells[columnIndex].textContent.trim().includes('Oui') ? 1 : 0;
                break;
            case 4:
                // Custom hierarchy for role sorting: Admin > Manager > etc.
                const roleHierarchy = {
                    'Administrateur': 1,
                    'Responsable Club': 2,
                    'Responsable Raid': 3,
                    'Responsable Course': 4,
                    'Coureur': 5
                };

                const aRoles = Array.from(a.cells[columnIndex].querySelectorAll('span.inline-flex')).map(span => span.textContent.trim());
                const bRoles = Array.from(b.cells[columnIndex].querySelectorAll('span.inline-flex')).map(span => span.textContent.trim());

                // Find the highest ranking role (lowest number) for each user
                aValue = Math.min(...aRoles.map(role => roleHierarchy[role] || 999));
                bValue = Math.min(...bRoles.map(role => roleHierarchy[role] || 999));

                // Handle users with no roles (push to bottom)
                if (aRoles.length === 0) aValue = 999;
                if (bRoles.length === 0) bValue = 999;
                break;
            default:
                aValue = a.cells[columnIndex].textContent.trim();
                bValue = b.cells[columnIndex].textContent.trim();
        }

        if (typeof aValue === 'string' && typeof bValue === 'string') {
            return direction === 'asc'
                ? aValue.localeCompare(bValue, 'fr')
                : bValue.localeCompare(aValue, 'fr');
        } else {
            return direction === 'asc' ? aValue - bValue : bValue - aValue;
        }
    });

    // Re-append rows in sorted order, ensuring detail rows follow their parent row
    rows.forEach(row => {
        const userId = row.onclick.toString().match(/user-([^']+)/)[1];
        const detailsRow = document.getElementById(`user-${userId}`);
        tbody.appendChild(row);
        tbody.appendChild(detailsRow);
    });
}

/**
 * Toggles visibility of the detail row below a user entry.
 */
function toggleDetails(id) {
    const element = document.getElementById(id);
    element.classList.toggle('hidden');
}

/**
 * Fetches user data via AJAX and populates the Edit Modal.
 */
function openEditModal(userId) {
    fetch(`/admin/users/${userId}/edit`)
        .then(response => response.json())
        .then(data => {
            const form = document.getElementById('editForm');
            form.action = `/admin/users/${userId}`;

            // Populate inputs
            document.getElementById('edit_user_firstname').value = data.user.user_firstname || '';
            document.getElementById('edit_user_name').value = data.user.user_name || '';
            document.getElementById('edit_user_email').value = data.user.user_email || '';
            document.getElementById('edit_user_phone').value = data.user.user_phone || '';
            document.getElementById('edit_user_address').value = data.user.user_address || '';
            document.getElementById('edit_user_city').value = data.user.user_city || '';
            document.getElementById('edit_user_postal_code').value = data.user.user_postal_code || '';
            document.getElementById('edit_user_country').value = data.user.user_country || '';
            document.getElementById('edit_user_medical_doc_path').value = data.user.user_medical_doc_path || '';

            // Load club list dynamically
            loadUserClubs(data.user);

            document.getElementById('editModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        });
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Variables to store state for Role Modal logic
let roleModalUserId = null;
let roleModalUserName = null;
let roleModalOriginalRoles = [];

/**
 * Opens the role management modal and pre-checks existing roles.
 */
function openRoleModal(userId, userName, currentRoles) {
    const modal = document.getElementById('roleModal');
    const form = document.getElementById('roleForm');
    const userNameSpan = document.getElementById('modalUserName');

    roleModalUserId = userId;
    roleModalUserName = userName;
    roleModalOriginalRoles = currentRoles;

    const actionUrl = "{{ route('admin.users.roles.update', ['userId' => '__USER_ID__']) }}";
    form.action = actionUrl.replace('__USER_ID__', userId);

    userNameSpan.textContent = userName;

    // Check appropriate boxes based on current roles
    const checkboxes = form.querySelectorAll('input[type="checkbox"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = currentRoles.includes(parseInt(checkbox.value));
    });

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeRoleModal() {
    document.getElementById('roleModal').classList.add('hidden');
    // Reset specific UI elements for Club Manager logic
    document.getElementById('club_manager_options').classList.add('hidden');
    document.getElementById('club_replacement_info').classList.add('hidden');
    document.getElementById('selected_club_id').value = '';
    document.body.style.overflow = 'auto';
}

/**
 * Shows/Hides extra options when "Club Manager" checkbox is toggled.
 */
function toggleClubManagerOptions() {
    const checkbox = document.getElementById('role_club_manager');
    const options = document.getElementById('club_manager_options');

    if (checkbox.checked) {
        options.classList.remove('hidden');
    } else {
        options.classList.add('hidden');
        document.getElementById('club_replacement_info').classList.add('hidden');
        document.getElementById('selected_club_id').value = '';
    }
}

/**
 * Checks if the selected club already has an owner.
 * If yes, displays a warning that the current owner will be replaced.
 */
function checkClubManager() {
    const select = document.getElementById('selected_club_id');
    const selectedOption = select.options[select.selectedIndex];
    const replacementInfo = document.getElementById('club_replacement_info');
    const currentOwnerName = document.getElementById('current_owner_name');

    if (selectedOption.value && selectedOption.dataset.ownerId) {
        currentOwnerName.textContent = selectedOption.dataset.ownerName;
        replacementInfo.classList.remove('hidden');
    } else {
        replacementInfo.classList.add('hidden');
    }
}

/**
 * Validates and submits the role form.
 * Handles the edge case where a user LOSES the "Club Manager" role.
 * If they do, we must check if they manage clubs and trigger replacement logic.
 */
async function submitRoleForm() {
    const form = document.getElementById('roleForm');
    const clubManagerCheckbox = document.getElementById('role_club_manager');
    const clubSelect = document.getElementById('selected_club_id');

    // Validation: If Club Manager is checked, a club must be selected
    if (clubManagerCheckbox && clubManagerCheckbox.checked) {
        if (!clubSelect.value) {
            showToast('Veuillez sélectionner un club pour le rôle de responsable de club.', 'error');
            return;
        }

        // Add club_id hidden input
        const clubIdInput = document.createElement('input');
        clubIdInput.type = 'hidden';
        clubIdInput.name = 'club_id';
        clubIdInput.value = clubSelect.value;
        form.appendChild(clubIdInput);
    }

    // Logic: Check if the Club Manager role (ID 2) is being REMOVED
    const hadClubManagerRole = roleModalOriginalRoles.includes(2);
    const hasClubManagerRole = clubManagerCheckbox && clubManagerCheckbox.checked;

    if (hadClubManagerRole && !hasClubManagerRole) {
        // User is losing manager status. Async check if they own clubs.
        try {
            const response = await fetch(`/admin/users/${roleModalUserId}/owned-clubs`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Erreur lors de la vérification des clubs');
            }

            const data = await response.json();

            if (data.ownedClubs && data.ownedClubs.length > 0) {
                // User owns clubs -> Stop submission -> Show Replacement Modal
                await showClubRoleReplacementModal(data.ownedClubs, data.validatedMembers);
                return; 
            }
        } catch (error) {
            console.error('Erreur:', error);
            showToast('Erreur lors de la vérification des clubs', 'error');
            return;
        }
    }

    form.submit();
}

// Stores the ID of the user currently being edited via AJAX
let currentUserId = null;

/**
 * Generates the HTML list of clubs for a user inside the Edit Modal.
 */
function loadUserClubs(user) {
    currentUserId = user.user_id;
    const clubsList = document.getElementById('userClubsList');

    if (!user.clubs || user.clubs.length === 0) {
        clubsList.innerHTML = `
            <div class="text-center py-4 text-gray-500 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto mb-2 opacity-50">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                Aucun club associé
            </div>
        `;
        return;
    }

    clubsList.innerHTML = user.clubs.map(club => `
        <div class="flex items-center justify-between p-3 border-2 border-gray-200 rounded-lg bg-white">
            <div class="flex-1">
                <div class="font-bold text-gray-900">${club.club_name}</div>
            </div>
            <button type="button" onclick="confirmRemoveClub(${club.club_id}, '${club.club_name}')"
                class="px-3 py-2 text-white rounded-lg text-sm font-bold hover:opacity-90 transition"
                style="background-color: #D32F2F;"
                title="Retirer du club">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18"/>
                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                </svg>
            </button>
        </div>
    `).join('');
}

// UI Toggles for Add Club sub-form
function showAddClubForm() {
    document.getElementById('addClubForm').classList.remove('hidden');
    document.getElementById('new_club_id').value = '';
}

function hideAddClubForm() {
    document.getElementById('addClubForm').classList.add('hidden');
    document.getElementById('new_club_id').value = '';
    document.getElementById('edit_memb_license_number').value = '';
}

/**
 * Creates a dynamic form to submit a new club association.
 */
function addClubToUser() {
    const clubId = document.getElementById('new_club_id').value;
    const license = document.getElementById('edit_memb_license_number').value;

    if (!clubId) {
        showToast('Veuillez sélectionner un club.', 'error');
        return;
    }

    if (!license || license.trim() === '') {
        showToast('Veuillez renseigner un numéro de licence.', 'error');
        return;
    }

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/users/${currentUserId}/clubs`;

    form.innerHTML = `
        @csrf
        <input type="hidden" name="club_id" value="${clubId}">
        <input type="hidden" name="memb_license_number" value="${license}">
    `;

    document.body.appendChild(form);
    form.submit();
}

// Variables for managing state across delete/remove confirmation modals
let pendingDeleteUserId = null;
let pendingRemoveClubId = null;
let pendingRemoveClubName = null;
let pendingRemoveClubData = null;

/**
 * Initiates the process to remove a user from a club.
 * Checks via AJAX if the user owns the club. If so, triggers replacement flow.
 */
async function confirmRemoveClub(clubId, clubName) {
    pendingRemoveClubId = clubId;
    pendingRemoveClubName = clubName;

    try {
        const response = await fetch(`/admin/users/${currentUserId}/clubs/${clubId}/check-ownership`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Erreur lors de la vérification');
        }

        const data = await response.json();

        if (data.isOwner) {
            // User owns the club -> Show Replacement Modal
            await showRemoveClubReplacementModal(data.club, data.members);
        } else {
            // User is a member -> Show Standard Confirmation
            document.getElementById('confirmRemoveClubName').textContent = clubName;
            document.getElementById('confirmRemoveClubModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    } catch (error) {
        console.error('Erreur:', error);
        showToast('Erreur lors de la vérification du responsable', 'error');
    }
}

function closeConfirmRemoveClubModal() {
    document.getElementById('confirmRemoveClubModal').classList.add('hidden');
    pendingRemoveClubId = null;
    pendingRemoveClubName = null;
    document.body.style.overflow = 'auto';
}

function executeRemoveClub() {
    if (!pendingRemoveClubId) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/users/${currentUserId}/clubs/${pendingRemoveClubId}`;

    form.innerHTML = `
        @csrf
        @method('DELETE')
    `;

    document.body.appendChild(form);
    form.submit();
}

// State for replacement logic when removing a club owner
let removeClubReplacementData = {};

/**
 * Reuses the "Club Role Replacement" modal structure but adapts it 
 * for the "Remove Club" action instead of "Update Role" action.
 */
async function showRemoveClubReplacementModal(club, members) {
    document.getElementById('clubRoleReplacementUserName').textContent = `${document.getElementById('editUserName').textContent}`;

    const clubRoleReplacementList = document.getElementById('clubRoleReplacementList');

    // Build the selection UI dynamically
    clubRoleReplacementList.innerHTML = `
        <div class="p-4 rounded-lg border-2 border-gray-200 bg-white">
            <div class="flex items-center gap-3 mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #FBC02D;">
                    <circle cx="12" cy="12" r="10"/>
                </svg>
                <div>
                    <p class="font-bold text-gray-900">${club.club_name}</p>
                    <p class="text-xs text-gray-500">Sélectionnez un nouveau responsable</p>
                </div>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nouveau responsable *</label>
                    <select id="replacement_club_remove_${club.club_id}"
                            class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-offset-2 focus:outline-none"
                            style="focus:ring-color: #44843C;"
                            onchange="updateRemoveClubReplacement(${club.club_id})">
                        <option value="">-- Sélectionner un remplaçant --</option>
                        ${members.map(member => `
                            <option value="${member.user_id}" data-license="${member.memb_license_number || ''}">${member.user_firstname} ${member.user_name}${member.memb_license_number ? ' (Licence: ' + member.memb_license_number + ')' : ''}</option>
                        `).join('')}
                    </select>
                </div>

                {{-- Hidden license field, shown if selected user has no license --}}
                <div id="license_field_remove_${club.club_id}" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Numéro de licence *</label>
                    <input type="text"
                           id="license_input_remove_${club.club_id}"
                           class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-offset-2 focus:outline-none"
                           style="focus:ring-color: #44843C;"
                           placeholder="Ex: 123456"
                           onchange="updateRemoveClubReplacementLicense(${club.club_id})">
                    <p class="text-xs text-gray-500 mt-1">Ce membre n'a pas de licence pour ce club</p>
                </div>
            </div>
        </div>
    `;

    removeClubReplacementData = { club_id: club.club_id };

    document.getElementById('clubRoleReplacementModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    // Hijack the confirm button of the modal for this specific action
    const confirmButton = document.querySelector('#clubRoleReplacementModal button[onclick="executeRoleChangeWithReplacement()"]');
    confirmButton.setAttribute('onclick', 'executeRemoveClubWithReplacement()');
    confirmButton.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 6h18"/>
            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
        </svg>
        Confirmer et retirer du club
    `;
}

/**
 * Updates logic when a replacement user is selected.
 * Checks if license is required.
 */
function updateRemoveClubReplacement(clubId) {
    const select = document.getElementById(`replacement_club_remove_${clubId}`);
    const selectedOption = select.options[select.selectedIndex];
    const licenseField = document.getElementById(`license_field_remove_${clubId}`);
    const licenseInput = document.getElementById(`license_input_remove_${clubId}`);

    if (select.value) {
        const existingLicense = selectedOption.dataset.license;

        if (!existingLicense) {
            // Show input if license missing
            licenseField.classList.remove('hidden');
            licenseInput.value = '';
        } else {
            // Hide input if license exists
            licenseField.classList.add('hidden');
            removeClubReplacementData.replacement_user_id = select.value;
            removeClubReplacementData.replacement_license = existingLicense;
        }
    } else {
        licenseField.classList.add('hidden');
        delete removeClubReplacementData.replacement_user_id;
        delete removeClubReplacementData.replacement_license;
    }
}

function updateRemoveClubReplacementLicense(clubId) {
    const select = document.getElementById(`replacement_club_remove_${clubId}`);
    const licenseInput = document.getElementById(`license_input_remove_${clubId}`);

    if (select.value && licenseInput.value) {
        removeClubReplacementData.replacement_user_id = select.value;
        removeClubReplacementData.replacement_license = licenseInput.value;
    }
}

function executeRemoveClubWithReplacement() {
    if (!removeClubReplacementData.replacement_user_id) {
        showToast('Veuillez sélectionner un remplaçant pour le club.', 'error');
        return;
    }

    if (!removeClubReplacementData.replacement_license) {
        showToast('Veuillez saisir le numéro de licence pour le nouveau responsable.', 'error');
        return;
    }

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/users/${currentUserId}/clubs/${pendingRemoveClubId}`;

    form.innerHTML = `
        @csrf
        @method('DELETE')
        <input type="hidden" name="replacement_user_id" value="${removeClubReplacementData.replacement_user_id}">
        <input type="hidden" name="replacement_license" value="${removeClubReplacementData.replacement_license}">
    `;

    closeClubRoleReplacementModal();
    document.body.appendChild(form);
    form.submit();
}

// Variable to store replacement mapping when roles change
let clubRoleReplacements = {};

/**
 * Shows a modal to pick replacements for clubs when a User Role (Manager) is being removed.
 */
async function showClubRoleReplacementModal(ownedClubs, validatedMembersByClub) {
    closeRoleModal(); // Close the previous modal

    document.getElementById('clubRoleReplacementUserName').textContent = roleModalUserName;
    const clubRoleReplacementList = document.getElementById('clubRoleReplacementList');

    // Generate UI for each club needing a new owner
    clubRoleReplacementList.innerHTML = ownedClubs.map(club => {
        const members = validatedMembersByClub['club_' + club.club_id] || [];

        return `
            <div class="p-4 rounded-lg border-2 border-gray-200 bg-white">
                <div class="flex items-center gap-3 mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #FBC02D;">
                        <circle cx="12" cy="12" r="10"/>
                    </svg>
                    <div>
                        <p class="font-bold text-gray-900">${club.club_name}</p>
                        <p class="text-xs text-gray-500">Sélectionnez un nouveau responsable</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nouveau responsable *</label>
                        <select id="replacement_club_${club.club_id}"
                                class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-offset-2 focus:outline-none"
                                style="focus:ring-color: #44843C;"
                                onchange="updateClubRoleReplacement(${club.club_id})">
                            <option value="">-- Sélectionner un remplaçant --</option>
                            ${members.map(member => `
                                <option value="${member.user_id}" data-license="${member.memb_license_number || ''}">${member.user_firstname} ${member.user_name}${member.memb_license_number ? ' (Licence: ' + member.memb_license_number + ')' : ''}</option>
                            `).join('')}
                        </select>
                    </div>

                    <div id="license_field_role_${club.club_id}" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Numéro de licence *</label>
                        <input type="text"
                               id="license_input_role_${club.club_id}"
                               class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-offset-2 focus:outline-none"
                               style="focus:ring-color: #44843C;"
                               placeholder="Ex: 123456"
                               onchange="updateClubRoleReplacementLicense(${club.club_id})">
                        <p class="text-xs text-gray-500 mt-1">Ce membre n'a pas de licence pour ce club</p>
                    </div>
                </div>
            </div>
        `;
    }).join('');

    clubRoleReplacements = {};

    document.getElementById('clubRoleReplacementModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    // Reset button to default Role Change behavior
    const confirmButton = document.querySelector('#clubRoleReplacementModal button[onclick*="execute"]');
    if (confirmButton) {
        confirmButton.setAttribute('onclick', 'executeRoleChangeWithReplacement()');
        confirmButton.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6L9 17l-5-5"/>
            </svg>
            Confirmer les remplacements
        `;
    }
}

// Logic handles mapping selected users to club IDs and checking license requirements
function updateClubRoleReplacement(clubId) {
    const select = document.getElementById(`replacement_club_${clubId}`);
    const selectedOption = select.options[select.selectedIndex];
    const licenseField = document.getElementById(`license_field_role_${clubId}`);
    const licenseInput = document.getElementById(`license_input_role_${clubId}`);

    if (select.value) {
        const existingLicense = selectedOption.dataset.license;

        if (!existingLicense) {
            licenseField.classList.remove('hidden');
            licenseInput.value = '';
            clubRoleReplacements[clubId] = {
                user_id: select.value,
                license: null
            };
        } else {
            licenseField.classList.add('hidden');
            clubRoleReplacements[clubId] = {
                user_id: select.value,
                license: existingLicense
            };
        }
    } else {
        licenseField.classList.add('hidden');
        delete clubRoleReplacements[clubId];
    }
}

function updateClubRoleReplacementLicense(clubId) {
    const licenseInput = document.getElementById(`license_input_role_${clubId}`);

    if (clubRoleReplacements[clubId] && licenseInput.value) {
        clubRoleReplacements[clubId].license = licenseInput.value;
    }
}

function closeClubRoleReplacementModal() {
    document.getElementById('clubRoleReplacementModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    clubRoleReplacements = {};
}

/**
 * Final execution of role updates including the replacement mapping.
 * Submits the original Role Form with added hidden inputs.
 */
function executeRoleChangeWithReplacement() {
    const form = document.getElementById('roleForm');

    // Validation: Check all clubs have a replacement
    const selects = document.querySelectorAll('[id^="replacement_club_"]');
    let allSelected = true;
    let allLicensesProvided = true;

    selects.forEach(select => {
        if (!select.value) {
            allSelected = false;
        }
    });

    if (!allSelected) {
        showToast('Veuillez sélectionner un remplaçant pour chaque club.', 'error');
        return;
    }

    for (const clubId in clubRoleReplacements) {
        if (!clubRoleReplacements[clubId].license) {
            allLicensesProvided = false;
            break;
        }
    }

    if (!allLicensesProvided) {
        showToast('Veuillez saisir le numéro de licence pour tous les responsables de club.', 'error');
        return;
    }

    // Prepare JSON data for backend
    const replacements = Object.keys(clubRoleReplacements).map(clubId => ({
        club_id: parseInt(clubId),
        replacement_user_id: parseInt(clubRoleReplacements[clubId].user_id),
        license: clubRoleReplacements[clubId].license
    }));

    // Inject hidden input into existing form
    const replacementsInput = document.createElement('input');
    replacementsInput.type = 'hidden';
    replacementsInput.name = 'club_replacements';
    replacementsInput.value = JSON.stringify(replacements);
    form.appendChild(replacementsInput);

    closeClubRoleReplacementModal();
    form.submit();
}

/**
 * Initiates User Deletion.
 * Checks via AJAX if user has responsibilities (Club/Raid/Race).
 * If yes -> Show Replacement Modal.
 * If no -> Show Simple Confirmation.
 */
async function confirmDelete(userId, userName) {
    pendingDeleteUserId = userId;

    try {
        const response = await fetch(`/admin/users/${userId}/check-responsibilities`);
        const data = await response.json();

        if (data.hasResponsibilities) {
            showReplacementModal(userId, userName, data.responsibilities, data.usersByResponsibility);
        } else {
            document.getElementById('confirmDeleteUserName').textContent = userName;
            document.getElementById('confirmDeleteModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    } catch (error) {
        console.error('Erreur lors de la vérification des responsabilités:', error);
        showToast('Une erreur est survenue lors de la vérification des responsabilités.', 'error');
    }
}

let pendingReplacements = {};

/**
 * Generates dynamic UI for replacing a user who manages Raids/Clubs/Races.
 */
function showReplacementModal(userId, userName, responsibilities, usersByResponsibility) {
    document.getElementById('replacementUserName').textContent = userName;

    // List the current responsibilities
    const responsibilitiesList = document.getElementById('responsibilitiesList');
    responsibilitiesList.innerHTML = responsibilities.map(resp => {
        const icons = {
            'club': '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #FBC02D;"><circle cx="12" cy="12" r="10"/></svg>',
            'raid': '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #5D4037;"><path d="m8 3 4 8 5-5 5 15H2L8 3z"/></svg>',
            'race': '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #1976D2;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>'
        };

        return `
            <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 border border-gray-200">
                ${icons[resp.type]}
                <div class="flex-1">
                    <p class="font-bold text-gray-900">${resp.name}</p>
                </div>
            </div>
        `;
    }).join('');

    // Generate dropdowns for replacements
    const replacementSelectors = document.getElementById('replacementSelectors');
    replacementSelectors.innerHTML = responsibilities.map(resp => {
        const responsibilityKey = `${resp.type}_${resp.id}`;
        const availableUsers = usersByResponsibility[responsibilityKey] || [];

        const typeLabels = {
            'club': 'le club',
            'raid': 'le raid',
            'race': 'la course'
        };

        return `
            <div class="bg-white p-4 rounded-lg border-2 border-gray-200">
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    Remplaçant pour ${typeLabels[resp.type]} : <span class="text-gray-900">${resp.name}</span>
                </label>
                ${availableUsers.length > 0 ? `
                    <select data-type="${resp.type}" data-id="${resp.id}" class="replacement-selector w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-offset-2 focus:outline-none" style="border-color: ${resp.type === 'club' ? '#FBC02D' : resp.type === 'raid' ? '#5D4037' : '#1976D2'};" onchange="handleReplacementChange('${resp.type}', ${resp.id})">
                        <option value="">-- Sélectionner un utilisateur --</option>
                        ${availableUsers.map(user => `
                            <option value="${user.user_id}" data-license="${user.memb_license_number || ''}">${user.user_firstname} ${user.user_name}${user.memb_license_number ? ' (Licence: ' + user.memb_license_number + ')' : ''}</option>
                        `).join('')}
                    </select>
                    ${resp.type === 'club' ? `
                        <div id="license_field_${resp.type}_${resp.id}" class="hidden mt-3">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Numéro de licence *</label>
                            <input type="text"
                                   id="license_input_${resp.type}_${resp.id}"
                                   data-type="${resp.type}"
                                   data-id="${resp.id}"
                                   class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-offset-2 focus:outline-none"
                                   placeholder="Ex: 123456">
                            <p class="text-xs text-gray-500 mt-1">Ce membre n'a pas de licence pour ce club</p>
                        </div>
                    ` : ''}
                ` : `
                    <div class="w-full px-4 py-3 bg-red-50 border-2 border-red-200 rounded-lg text-red-700 text-sm">
                        ⚠️ Aucun membre disponible pour ce ${typeLabels[resp.type]}
                    </div>
                `}
            </div>
        `;
    }).join('');

    document.getElementById('replacementModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function handleReplacementChange(type, id) {
    const selector = document.querySelector(`select[data-type="${type}"][data-id="${id}"]`);
    const selectedOption = selector.options[selector.selectedIndex];

    if (type === 'club') {
        const licenseField = document.getElementById(`license_field_${type}_${id}`);
        const licenseInput = document.getElementById(`license_input_${type}_${id}`);

        if (selector.value) {
            const existingLicense = selectedOption.dataset.license;

            if (!existingLicense) {
                licenseField.classList.remove('hidden');
                licenseInput.value = '';
            } else {
                licenseField.classList.add('hidden');
            }
        } else {
            licenseField.classList.add('hidden');
        }
    }
}

function closeReplacementModal() {
    document.getElementById('replacementModal').classList.add('hidden');
    pendingReplacements = {};
    document.body.style.overflow = 'auto';
}

function executeDeleteWithReplacement() {
    const selectors = document.querySelectorAll('.replacement-selector');
    const replacements = [];
    let allSelected = true;
    let allLicensesProvided = true;

    selectors.forEach(selector => {
        const replacementUserId = selector.value;
        if (!replacementUserId) {
            allSelected = false;
            return;
        }

        const replacement = {
            type: selector.dataset.type,
            id: selector.dataset.id,
            replacement_user_id: replacementUserId
        };

        // If it's a club, capture license info
        if (selector.dataset.type === 'club') {
            const selectedOption = selector.options[selector.selectedIndex];
            const existingLicense = selectedOption.dataset.license;

            if (existingLicense) {
                replacement.license = existingLicense;
            } else {
                const licenseInput = document.getElementById(`license_input_${selector.dataset.type}_${selector.dataset.id}`);
                if (licenseInput && licenseInput.value) {
                    replacement.license = licenseInput.value;
                } else {
                    allLicensesProvided = false;
                }
            }
        }

        replacements.push(replacement);
    });

    if (!allSelected) {
        showToast('Veuillez sélectionner un remplaçant pour chaque responsabilité.', 'error');
        return;
    }

    if (!allLicensesProvided) {
        showToast('Veuillez saisir le numéro de licence pour tous les responsables de club.', 'error');
        return;
    }

    // Submit deletion with serialized replacement data
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/users/${pendingDeleteUserId}`;

    form.innerHTML = `
        @csrf
        @method('DELETE')
        <input type="hidden" name="replacements" value='${JSON.stringify(replacements)}'>
    `;

    document.body.appendChild(form);
    form.submit();
}

function closeConfirmDeleteModal() {
    document.getElementById('confirmDeleteModal').classList.add('hidden');
    pendingDeleteUserId = null;
    document.body.style.overflow = 'auto';
}

function executeDelete() {
    if (!pendingDeleteUserId) return;

    const form = document.getElementById('deleteForm');
    form.action = `/admin/users/${pendingDeleteUserId}`;
    form.submit();
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeEditModal();
        closeRoleModal();
        closeConfirmDeleteModal();
        closeConfirmRemoveClubModal();
        closeReplacementModal();
    }
});

/**
 * Custom Toast Notification System
 * creates a floating alert and removes it after 5s
 */
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');

    const colors = {
        success: { bg: '#E8F5E9', border: '#44843C', text: '#44843C', icon: '#44843C' },
        error: { bg: '#FFEBEE', border: '#D32F2F', text: '#C62828', icon: '#D32F2F' }
    };

    const color = colors[type];

    toast.className = 'transform transition-all duration-300 ease-in-out translate-x-full opacity-0';
    toast.innerHTML = `
        <div class="flex items-center gap-3 px-6 py-4 rounded-xl shadow-2xl backdrop-blur-sm border-l-4 min-w-[320px] max-w-md"
             style="background: ${color.bg}; border-color: ${color.border}; color: ${color.text};">
            <div class="flex-shrink-0">
                ${type === 'success' ? `
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: ${color.icon};">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                ` : `
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: ${color.icon};">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="15" x2="9" y1="9" y2="15"/>
                        <line x1="9" x2="15" y1="9" y2="15"/>
                    </svg>
                `}
            </div>
            <p class="flex-1 font-medium text-sm">${message}</p>
            <button onclick="this.parentElement.parentElement.remove()" class="flex-shrink-0 hover:opacity-70 transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" x2="6" y1="6" y2="18"/>
                    <line x1="6" x2="18" y1="6" y2="18"/>
                </svg>
            </button>
        </div>
    `;

    container.appendChild(toast);

    // Entrance Animation
    setTimeout(() => {
        toast.classList.remove('translate-x-full', 'opacity-0');
    }, 10);

    // Auto removal
    setTimeout(() => {
        toast.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// On Page Load: Check for flash messages in DOM and trigger toasts
document.addEventListener('DOMContentLoaded', function() {
    const successNotif = document.getElementById('success-notification');
    const errorNotif = document.getElementById('error-notification');

    if (successNotif) {
        showToast(successNotif.textContent, 'success');
    }

    if (errorNotif) {
        showToast(errorNotif.textContent, 'error');
    }
});
</script>
@endsection