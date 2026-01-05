<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl w-full">
            <div class="bg-white rounded-lg shadow-md p-8">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 text-center">Inscription</h1>
                    <p class="mt-2 text-center text-gray-600">Créez votre compte</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-6">
                    @csrf

                    <!-- Nom et Prénom -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="lastname" class="block text-sm font-medium text-gray-700 mb-2">
                                Nom <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="lastname"
                                type="text"
                                name="lastname"
                                value="{{ old('lastname') }}"
                                required
                                autocomplete="family-name"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('lastname') border-red-500 @enderror"
                            >
                            @error('lastname')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="firstname" class="block text-sm font-medium text-gray-700 mb-2">
                                Prénom <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="firstname"
                                type="text"
                                name="firstname"
                                value="{{ old('firstname') }}"
                                required
                                autofocus
                                autocomplete="given-name"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('firstname') border-red-500 @enderror"
                            >
                            @error('firstname')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Courriel (adresse email) <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror"
                        >
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date de naissance -->
                    <div>
                        <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Date de naissance <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="birth_date"
                            type="text"
                            name="birth_date"
                            placeholder="JJ/MM/AAAA"
                            value="{{ old('birth_date') }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('birth_date') border-red-500 @enderror"
                        >
                        @error('birth_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Téléphone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            Téléphone <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="phone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            required
                            placeholder="06 12 34 56 78"
                            autocomplete="tel"
                            pattern="0[1-9][0-9]{8}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('phone') border-red-500 @enderror"
                        >
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Format : 10 chiffres commençant par 0</p>
                    </div>

                    <!-- Adresse -->
                    <div class="relative">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                            Adresse <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="address"
                            type="text"
                            name="address"
                            value="{{ old('address') }}"
                            required
                            autocomplete="off"
                            placeholder="Ex: 6 tchekhov paris, ou 6 rue anton tchekhov 75018"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('address') border-red-500 @enderror"
                        >
                        <div id="address-suggestions" class="absolute z-10 w-full bg-white border border-gray-300 rounded-lg shadow-lg mt-1 max-h-60 overflow-y-auto hidden"></div>
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Tapez n'importe quel mot de l'adresse (rue, ville, code postal...)</p>
                    </div>

                    <!-- Mot de passe -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                Mot de passe <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @enderror"
                            >
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Minimum 8 caractères</p>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                Confirmer le mot de passe <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                        </div>
                    </div>

                    <!-- Toggle Licencié -->
                    <div class="border-t border-gray-200 pt-6">
                        <div class="flex items-center gap-3">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input
                                    type="checkbox"
                                    id="is_licensed"
                                    name="is_licensed"
                                    value="1"
                                    {{ old('is_licensed') ? 'checked' : '' }}
                                    class="sr-only peer"
                                >
                                <div class="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                            <span class="text-sm font-medium text-gray-700">
                                J'ai une licence de course d'orientation
                            </span>
                        </div>
                    </div>

                    <!-- Champs licence (conditionnels) -->
                    <div id="license-fields" class="flex flex-col gap-4 hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="license_number" class="block text-sm font-medium text-gray-700 mb-2">
                                    Numéro de licence <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="license_number"
                                    type="text"
                                    name="license_number"
                                    value="{{ old('license_number') }}"
                                    placeholder="Ex: 123456789"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('license_number') border-red-500 @enderror"
                                    disabled
                                >
                                @error('license_number')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="club_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Club <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="club_id"
                                    name="club_id"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('club_id') border-red-500 @enderror"
                                    disabled
                                >
                                    <option value="">Sélectionnez un club</option>
                                    @foreach(\App\Models\Club::orderBy('name')->get() as $club)
                                        <option value="{{ $club->id }}" {{ old('club_id') == $club->id ? 'selected' : '' }}>
                                            {{ $club->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('club_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4">
                        <button
                            type="submit"
                            class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-500/50 font-medium transition"
                        >
                            S'inscrire
                        </button>

                        <p class="text-center text-sm text-gray-600">
                            Vous avez déjà un compte ?
                            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                Se connecter
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Toggle des champs de licence
        const isLicensedCheckbox = document.getElementById('is_licensed');
        const licenseFields = document.getElementById('license-fields');
        const licenseNumberInput = document.getElementById('license_number');
        const clubIdSelect = document.getElementById('club_id');

        function toggleLicenseFields() {
            if (isLicensedCheckbox.checked) {
                licenseFields.classList.remove('hidden');
                licenseNumberInput.disabled = false;
                licenseNumberInput.required = true;
                clubIdSelect.disabled = false;
                clubIdSelect.required = true;
            } else {
                licenseFields.classList.add('hidden');
                licenseNumberInput.disabled = true;
                licenseNumberInput.required = false;
                clubIdSelect.disabled = true;
                clubIdSelect.required = false;
                // Vider les valeurs pour ne pas les envoyer
                licenseNumberInput.value = '';
                clubIdSelect.value = '';
            }
        }

        isLicensedCheckbox.addEventListener('change', toggleLicenseFields);

        // Initialiser l'état au chargement de la page
        toggleLicenseFields();

        // Auto-complétion d'adresse avec l'API Adresse du gouvernement français
        const addressInput = document.getElementById('address');
        const addressSuggestions = document.getElementById('address-suggestions');
        let debounceTimer;
        let currentFocus = -1;

        addressInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            const query = this.value.trim();

            if (query.length < 2) {
                addressSuggestions.innerHTML = '';
                addressSuggestions.classList.add('hidden');
                return;
            }

            debounceTimer = setTimeout(() => {
                // L'API gère automatiquement les recherches flexibles (mots dans le désordre, etc.)
                fetch(`https://api-adresse.data.gouv.fr/search/?q=${encodeURIComponent(query)}&limit=8&autocomplete=1`)
                    .then(response => response.json())
                    .then(data => {
                        addressSuggestions.innerHTML = '';

                        if (data.features && data.features.length > 0) {
                            data.features.forEach((feature, index) => {
                                const div = document.createElement('div');
                                div.className = 'px-4 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-b-0';
                                div.innerHTML = `
                                    <div class="font-medium text-gray-900">${feature.properties.name || feature.properties.label}</div>
                                    <div class="text-sm text-gray-600">${feature.properties.postcode || ''} ${feature.properties.city || ''}</div>
                                `;

                                div.addEventListener('click', function() {
                                    addressInput.value = feature.properties.label;
                                    addressSuggestions.innerHTML = '';
                                    addressSuggestions.classList.add('hidden');
                                });

                                addressSuggestions.appendChild(div);
                            });
                            addressSuggestions.classList.remove('hidden');
                        } else {
                            addressSuggestions.innerHTML = '<div class="px-4 py-3 text-sm text-gray-500">Aucune adresse trouvée</div>';
                            addressSuggestions.classList.remove('hidden');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur lors de la récupération des adresses:', error);
                        addressSuggestions.innerHTML = '';
                        addressSuggestions.classList.add('hidden');
                    });
            }, 300);
        });

        // Fermer les suggestions quand on clique ailleurs
        document.addEventListener('click', function(e) {
            if (e.target !== addressInput) {
                addressSuggestions.classList.add('hidden');
            }
        });

        // Navigation au clavier dans les suggestions
        addressInput.addEventListener('keydown', function(e) {
            const suggestions = addressSuggestions.querySelectorAll('div[class*="cursor-pointer"]');

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                currentFocus++;
                if (currentFocus >= suggestions.length) currentFocus = 0;
                setActive(suggestions);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                currentFocus--;
                if (currentFocus < 0) currentFocus = suggestions.length - 1;
                setActive(suggestions);
            } else if (e.key === 'Enter' && currentFocus > -1) {
                e.preventDefault();
                if (suggestions[currentFocus]) {
                    suggestions[currentFocus].click();
                }
            }
        });

        function setActive(suggestions) {
            suggestions.forEach((s, i) => {
                if (i === currentFocus) {
                    s.classList.add('bg-blue-50');
                } else {
                    s.classList.remove('bg-blue-50');
                }
            });
        }

    </script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>
    <script>
        // Calendrier de date de naissance en français
        flatpickr("#birth_date", {
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d/m/Y",
            locale: "fr",
            maxDate: "today",
            allowInput: true
        });
    </script>
</body>
</html>
