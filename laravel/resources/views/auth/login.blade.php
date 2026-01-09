<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - {{ config('app.name') }}</title>
    
    {{-- Load compiled assets (Tailwind CSS & JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full">
            <div class="bg-white rounded-lg shadow-md p-8">
                {{-- Header Section --}}
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 text-center">Connexion</h1>
                    <p class="mt-2 text-center text-gray-600">Connectez-vous à votre compte</p>
                </div>

                {{-- Login Form --}}
                <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-6">
                    @csrf {{-- CSRF Token required for security --}}

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Courriel (adresse email) <span class="text-red-500">*</span>
                        </label>
                        {{-- 
                            old('email'): Repopulates the field if validation fails.
                            @error: Adds a red border if this specific field has an error.
                        --}}
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] @error('email') border-red-500 @enderror"
                        >
                        {{-- Error Message Display --}}
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Mot de passe <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] @error('password') border-red-500 @enderror"
                            >
                            {{-- Visibility Toggle Button (Eye Icon) --}}
                            <button
                                type="button"
                                onclick="togglePassword('password', 'togglePasswordIcon')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700"
                            >
                                <svg id="togglePasswordIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center">
                        <input
                            id="remember"
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 text-[#44843c] bg-gray-100 border-gray-300 rounded focus:ring-[#44843c] focus:ring-2"
                        >
                        <label for="remember" class="ml-2 text-sm text-gray-700">
                            Se souvenir de moi
                        </label>
                    </div>

                    <div class="flex flex-col gap-4">
                        <button
                            type="submit"
                            class="w-full bg-[#44843c] text-white py-2 px-4 rounded-lg hover:bg-[#2D5C28] focus:ring-4 focus:ring-[#44843c]/50 font-medium transition"
                        >
                            Se connecter
                        </button>

                        <p class="text-center text-sm text-gray-600">
                            Vous n'avez pas de compte ?
                            <a href="{{ route('register') }}" class="text-[#44843c] hover:text-[#2D5C28] font-medium">
                                S'inscrire
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Password Visibility Logic
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text'; // Show password
                // Change icon to "Eye Slash"
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                `;
            } else {
                input.type = 'password'; // Hide password
                // Change icon back to "Eye"
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            }
        }
    </script>
</body>
</html>