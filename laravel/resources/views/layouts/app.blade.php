<!DOCTYPE html>
<html>
<head>
    <title>Course d'orientation</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            /* Couleurs principales des rôles */
            --color-admin: #D32F2F;
            --color-club: #44843C;
            --color-course: #1976D2;
            --color-raid: #5D4037;
            --color-club-manager: #FBC02D;
            --color-warning: #F57C00;

            /* Couleurs sémantiques */
            --color-success: #44843C;
            --color-danger: #D32F2F;
            --color-info: #1976D2;

            /* Couleurs hover/darker */
            --color-club-dark: #2D5C28;

            /* Arrière-plans */
            --bg-light: #FDF8F6;
            --bg-success-light: #E8F5E9;
            --bg-warning-light: #FFF9E5;
            --bg-danger-light: #FFEBEE;
            --bg-club-light: #F1F8E9;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <x-header />

    <main class="flex-grow">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>