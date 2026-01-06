<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - <?php echo e(config('app.name')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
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

                <form method="POST" action="<?php echo e(route('register')); ?>" class="flex flex-col gap-6">
                    <?php echo csrf_field(); ?>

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
                                value="<?php echo e(old('lastname')); ?>"
                                required
                                autocomplete="family-name"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#3c883c] focus:border-[#3c883c] <?php $__errorArgs = ['lastname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            >
                            <?php $__errorArgs = ['lastname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="firstname" class="block text-sm font-medium text-gray-700 mb-2">
                                Prénom <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="firstname"
                                type="text"
                                name="firstname"
                                value="<?php echo e(old('firstname')); ?>"
                                required
                                autofocus
                                autocomplete="given-name"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#3c883c] focus:border-[#3c883c] <?php $__errorArgs = ['firstname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            >
                            <?php $__errorArgs = ['firstname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                            value="<?php echo e(old('email')); ?>"
                            required
                            autocomplete="email"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#3c883c] focus:border-[#3c883c] <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        >
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                            value="<?php echo e(old('birth_date')); ?>"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#3c883c] focus:border-[#3c883c] <?php $__errorArgs = ['birth_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        >
                        <?php $__errorArgs = ['birth_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                            value="<?php echo e(old('address')); ?>"
                            required
                            autocomplete="off"
                            placeholder="Ex: 6 tchekhov paris, ou 6 rue anton tchekhov 75018"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#3c883c] focus:border-[#3c883c] <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        >
                        <div id="address-suggestions" class="absolute z-10 w-full bg-white border border-gray-300 rounded-lg shadow-lg mt-1 max-h-60 overflow-y-auto hidden"></div>
                        <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <p class="mt-1 text-xs text-gray-500">Tapez n'importe quel mot de l'adresse (rue, ville, code postal...)</p>
                    </div>

                    <!-- Mot de passe -->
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
                                    class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#3c883c] focus:border-[#3c883c] <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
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
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                            <!-- Requirements du mot de passe -->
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
                                    class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#3c883c] focus:border-[#3c883c]"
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

                    <!-- Toggle Licencié -->
                    <div class="border-t border-gray-200 pt-6">
                        <div class="flex items-center gap-3">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input
                                    type="checkbox"
                                    id="is_licensed"
                                    name="is_licensed"
                                    value="1"
                                    <?php echo e(old('is_licensed') ? 'checked' : ''); ?>

                                    class="sr-only peer"
                                >
                                <div class="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-[#3c883c]/30 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#3c883c]"></div>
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
                                    value="<?php echo e(old('license_number')); ?>"
                                    placeholder="Ex: 123456789"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#3c883c] focus:border-[#3c883c] <?php $__errorArgs = ['license_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    disabled
                                >
                                <?php $__errorArgs = ['license_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div>
                                <label for="club_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Club <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="club_id"
                                    name="club_id"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#3c883c] focus:border-[#3c883c] <?php $__errorArgs = ['club_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    disabled
                                >
                                    <option value="">Sélectionnez un club</option>
                                    <?php $__currentLoopData = \App\Models\Club::orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $club): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($club->id); ?>" <?php echo e(old('club_id') == $club->id ? 'selected' : ''); ?>>
                                            <?php echo e($club->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['club_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4">
                        <button
                            type="submit"
                            class="w-full bg-[#3c883c] text-white py-2 px-4 rounded-lg hover:bg-[#2d6b2d] focus:ring-4 focus:ring-[#3c883c]/50 font-medium transition"
                        >
                            S'inscrire
                        </button>

                        <p class="text-center text-sm text-gray-600">
                            Vous avez déjà un compte ?
                            <a href="<?php echo e(route('login')); ?>" class="text-[#3c883c] hover:text-[#2d6b2d] font-medium">
                                Se connecter
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Toggle visibilité mot de passe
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

        // Validation en temps réel des requirements du mot de passe
        const passwordInput = document.getElementById('password');

        passwordInput.addEventListener('input', function() {
            const value = this.value;

            // Au moins 8 caractères
            updateRequirement('req-length', value.length >= 8);

            // Au moins 1 majuscule
            updateRequirement('req-uppercase', /[A-Z]/.test(value));

            // Au moins 1 minuscule
            updateRequirement('req-lowercase', /[a-z]/.test(value));

            // Au moins 1 chiffre
            updateRequirement('req-number', /[0-9]/.test(value));

            // Au moins 1 caractère spécial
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
                                div.className = 'px-4 py-3 hover:bg-[#e8f5e8] cursor-pointer border-b border-gray-100 last:border-b-0';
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
                    s.classList.add('bg-[#e8f5e8]');
                } else {
                    s.classList.remove('bg-[#e8f5e8]');
                }
            });
        }

    </script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>
    <script>
        // Calendrier de date de naissance en français avec auto-slashing
        const fp = flatpickr("#birth_date", {
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d/m/Y",
            locale: "fr",
            maxDate: "today",
            allowInput: true,
            onReady: function(selectedDates, dateStr, instance) {
                // Ajoute l'auto-slashing sur l'input alternatif (celui visible)
                const altInput = instance.altInput;

                altInput.addEventListener('input', function(e) {
                    // Récupère uniquement les chiffres
                    let value = this.value.replace(/\D/g, '');

                    // Limite à 8 chiffres
                    if (value.length > 8) {
                        value = value.slice(0, 8);
                    }

                    // Formate avec les slashes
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

                    // Sauvegarde la position du curseur
                    const cursorPos = this.selectionStart;
                    const oldLength = this.value.length;

                    // Met à jour la valeur
                    this.value = formatted;

                    // Réajuste le curseur si nécessaire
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
<?php /**PATH /home/adrien/Bureau/SAE/groupe3/laravel/resources/views/auth/register.blade.php ENDPATH**/ ?>