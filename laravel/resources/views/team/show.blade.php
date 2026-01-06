<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $team->team_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 dark:bg-gray-900">
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            @if(session('success'))
                <div class="bg-green-100 dark:bg-green-900/20 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Team Header -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">{{ $team->team_name }}</h1>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-600 dark:text-gray-400"><strong>Raid:</strong> {{ $team->race->raid->raid_name }}</p>
                        <p class="text-gray-600 dark:text-gray-400"><strong>Course:</strong> {{ $team->race->race_name }}</p>
                        <p class="text-gray-600 dark:text-gray-400"><strong>Date:</strong> {{ $team->race->race_start->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 dark:text-gray-400"><strong>Dossard:</strong> #{{ $team->team_bib_number }}</p>
                        <p class="text-gray-600 dark:text-gray-400"><strong>Capitaine:</strong> {{ $team->captain->user_firstname }} {{ $team->captain->user_name }}</p>
                        <p class="text-gray-600 dark:text-gray-400"><strong>Paiement:</strong>
                            @if($team->team_is_paid > 0)
                                <span class="text-green-600 dark:text-green-400">Payé ({{ $team->team_is_paid }}€)</span>
                            @else
                                <span class="text-yellow-600 dark:text-yellow-400">En attente</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Participants -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">
                    Membres de l'équipe ({{ $team->participants->count() }})
                </h2>
                <div class="space-y-2">
                    @foreach($team->participants as $participant)
                        <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-700 px-4 py-3 rounded-lg">
                            <div>
                                <div class="font-medium text-gray-900 dark:text-white">
                                    {{ $participant->user_firstname }} {{ $participant->user_name }}
                                    @if($participant->user_id === $team->user_id)
                                        <span class="ml-2 px-2 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs rounded">Capitaine</span>
                                    @endif
                                </div>
                                <div class="text-sm text-gray-600 dark:text-gray-400">{{ $participant->user_email }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ url('/') }}" class="px-6 py-3 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500 inline-block">
                    Retour à l'accueil
                </a>
            </div>
        </div>
    </div>
</body>
</html>
