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

                    {{-- Name Fields --}}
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
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] @error('lastname') border-red-500 @enderror"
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
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] @error('firstname') border-red-500 @enderror"
                            >
                            @error('firstname')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Email Field --}}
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
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] @error('email') border-red-500 @enderror"
                        >
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Birth Date & Phone --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-2">
                                Date de naissance <span class="text-red-500">*</span>
                            </label>
                            {{-- Flatpickr will attach to this input via JS at the bottom --}}
                            <input
                                id="birth_date"
                                type="text"
                                name="birth_date"
                                placeholder="JJ/MM/AAAA"
                                value="{{ old('birth_date') }}"
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] @error('birth_date') border-red-500 @enderror"
                            >
                            @error('birth_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                Téléphone
                            </label>
                            <input
                                id="phone"
                                type="tel"
                                name="phone"
                                value="{{ old('phone') }}"
                                placeholder="0612345678"
                                maxlength="10"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] @error('phone') border-red-500 @enderror"
                            >
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Address Autocomplete Section --}}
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
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] @error('address') border-red-500 @enderror"
                        >
                        <div id="address-suggestions" class="absolute z-10 w-full bg-white border border-gray-300 rounded-lg shadow-lg mt-1 max-h-60 overflow-y-auto hidden"></div>

                        <input type="hidden" id="city" name="city" value="{{ old('city') }}">
                        <input type="hidden" id="postal_code" name="postal_code" value="{{ old('postal_code') }}">
                        <input type="hidden" id="country" name="country" value="{{ old('country', 'France') }}">

                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @error('city')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @error('postal_code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <div id="address-preview" class="mt-2 text-xs text-gray-600 hidden">
                            <div class="bg-gray-50 p-2 rounded border border-gray-200">
                                <div><span class="font-medium">Rue:</span> <span id="preview-street"></span></div>
                                <div><span class="font-medium">Ville:</span> <span id="preview-city"></span></div>
                                <div><span class="font-medium">Code postal:</span> <span id="preview-postal"></span></div>
                                <div><span class="font-medium">Pays:</span> <span id="preview-country"></span></div>
                            </div>
                        </div>

                        <p class="mt-1 text-xs text-gray-500">Tapez n'importe quel mot de l'adresse (rue, ville, code postal...)</p>
                    </div>

                    {{-- Password Fields with live requirements check --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
                                    autocomplete="new-password"
                                    class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] @error('password') border-red-500 @enderror"
                                >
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

                            {{-- Password Complexity Requirements List --}}
                            <div id="password-requirements" class="mt-2 space-y-1 text-xs">
                                <div id="req-length" class="flex items-center gap-1 text-gray-500">
                                    <span class="req-icon">○</span>
                                    <span>Au moins 8 caractères</span>
                                </div>
                                <div id="req-uppercase" class="flex items-center gap-1 text-gray-500">
                                    <span class="req-icon">○</span>
                                    <span>Au moins 1 majuscule</span>
                                </div>
                                <div id="req-lowercase" class="flex items-center gap-1 text-gray-500">
                                    <span class="req-icon">○</span>
                                    <span>Au moins 1 minuscule</span>
                                </div>
                                <div id="req-number" class="flex items-center gap-1 text-gray-500">
                                    <span class="req-icon">○</span>
                                    <span>Au moins 1 chiffre</span>
                                </div>
                                <div id="req-special" class="flex items-center gap-1 text-gray-500">
                                    <span class="req-icon">○</span>
                                    <span>Au moins 1 caractère spécial (!@#$%^&*...)</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                Confirmer le mot de passe <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c]"
                                >
                                <button
                                    type="button"
                                    onclick="togglePassword('password_confirmation', 'togglePasswordConfirmIcon')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700"
                                >
                                    <svg id="togglePasswordConfirmIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- License Checkbox --}}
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
                                <div class="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-[#44843c]/30 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#44843c]"></div>
                            </label>
                            <span class="text-sm font-medium text-gray-700">
                                J'ai une licence de course d'orientation
                            </span>
                        </div>
                    </div>

                    {{-- Conditional License Fields (Shown via JS) --}}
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
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] @error('license_number') border-red-500 @enderror"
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
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#44843c] focus:border-[#44843c] @error('club_id') border-red-500 @enderror cursor-pointer focus:outline-none"
                                    disabled
                                >
                                    <option value="">Sélectionnez un club</option>
                                    @foreach(\App\Models\Club::orderBy('club_name')->get() as $club)
                                        <option value="{{ $club->club_id }}" {{ old('club_id') == $club->club_id ? 'selected' : '' }}>
                                            {{ $club->club_name }}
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
                            class="w-full bg-[#44843c] text-white py-2 px-4 rounded-lg hover:bg-[#2d5a27] focus:ring-4 focus:ring-[#44843c]/50 font-medium transition cursor-pointer focus:outline-none"
                        >
                            S'inscrire
                        </button>

                        <p class="text-center text-sm text-gray-600">
                            Vous avez déjà un compte ?
                            <a href="{{ route('login') }}" class="text-[#44843c] hover:text-[#2D5C28] font-medium">
                                Se connecter
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Password Visibility Toggle
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                `;
            } else {
                input.type = 'password';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            }
        }

        // Real-time Password Complexity Validation
        const passwordInput = document.getElementById('password');

        passwordInput.addEventListener('input', function() {
            const value = this.value;

            updateRequirement('req-length', value.length >= 8);
            updateRequirement('req-uppercase', /[A-Z]/.test(value));
            updateRequirement('req-lowercase', /[a-z]/.test(value));
            updateRequirement('req-number', /[0-9]/.test(value));
            updateRequirement('req-special', /[!@#$%^&*(),.?":{}|<>]/.test(value));
        });

        function updateRequirement(id, met) {
            const element = document.getElementById(id);
            const icon = element.querySelector('.req-icon');

            if (met) {
                element.classList.remove('text-gray-500');
                element.classList.add('text-green-600');
                icon.textContent = '✓';
            } else {
                element.classList.remove('text-green-600');
                element.classList.add('text-gray-500');
                icon.textContent = '○';
            }
        }

        // License Toggle Logic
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
                licenseNumberInput.value = '';
                clubIdSelect.value = '';
            }
        }

        isLicensedCheckbox.addEventListener('change', toggleLicenseFields);
        toggleLicenseFields(); // Run on load

        // Address Autocomplete (Government API)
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
                fetch(`https://api-adresse.data.gouv.fr/search/?q=${encodeURIComponent(query)}&limit=8&autocomplete=1`)
                    .then(response => response.json())
                    .then(data => {
                        addressSuggestions.innerHTML = '';

                        if (data.features && data.features.length > 0) {
                            data.features.forEach((feature, index) => {
                                const div = document.createElement('div');
                                div.className = 'px-4 py-3 hover:bg-[#E8F5E9] cursor-pointer border-b border-gray-100 last:border-b-0';
                                div.innerHTML = `
                                    <div class="font-medium text-gray-900">${feature.properties.name || feature.properties.label}</div>
                                    <div class="text-sm text-gray-600">${feature.properties.postcode || ''} ${feature.properties.city || ''}</div>
                                `;

                                div.addEventListener('click', function() {
                                    // Parse street logic (Number + Street Name)
                                    let street = '';
                                    if (feature.properties.housenumber) {
                                        street = feature.properties.housenumber + ' ';
                                    }
                                    if (feature.properties.street) {
                                        street += feature.properties.street;
                                    } else if (feature.properties.name) {
                                        street += feature.properties.name;
                                    }

                                    // Fill visible and hidden fields
                                    addressInput.value = street.trim();
                                    const city = feature.properties.city || '';
                                    const postalCode = feature.properties.postcode || '';
                                    const country = 'France';

                                    document.getElementById('city').value = city;
                                    document.getElementById('postal_code').value = postalCode;
                                    document.getElementById('country').value = country;

                                    // Update preview
                                    document.getElementById('preview-street').textContent = street.trim() || 'Non défini';
                                    document.getElementById('preview-city').textContent = city || 'Non défini';
                                    document.getElementById('preview-postal').textContent = postalCode || 'Non défini';
                                    document.getElementById('preview-country').textContent = country;
                                    document.getElementById('address-preview').classList.remove('hidden');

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

        // Hide suggestions when clicking elsewhere
        document.addEventListener('click', function(e) {
            if (e.target !== addressInput) {
                addressSuggestions.classList.add('hidden');
            }
        });

        // Keyboard Navigation for Address Suggestions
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
                    s.classList.add('bg-[#E8F5E9]');
                } else {
                    s.classList.remove('bg-[#E8F5E9]');
                }
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>
    <script>
        // Flatpickr Initialization with Masking
        const fp = flatpickr("#birth_date", {
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d/m/Y",
            locale: "fr",
            maxDate: "today",
            allowInput: true,
            onReady: function(selectedDates, dateStr, instance) {
                const altInput = instance.altInput;

                // Auto-formatting mask for manual date input
                altInput.addEventListener('input', function(e) {
                    let value = this.value.replace(/\D/g, ''); // Strip non-digits

                    if (value.length > 8) {
                        value = value.slice(0, 8);
                    }

                    let formatted = '';
                    if (value.length >= 1) {
                        formatted = value.slice(0, 2);
                    }
                    if (value.length >= 3) {
                        formatted += '/' + value.slice(2, 4);
                    }
                    if (value.length >= 5) {
                        formatted += '/' + value.slice(4, 8);
                    }

                    const cursorPos = this.selectionStart;
                    const oldLength = this.value.length;

                    this.value = formatted;

                    // Restore cursor position logic
                    if (formatted.length > oldLength) {
                        this.setSelectionRange(cursorPos + 1, cursorPos + 1);
                    } else {
                        this.setSelectionRange(cursorPos, cursorPos);
                    }
                });
            }
        });
    </script>
</body>
</html>