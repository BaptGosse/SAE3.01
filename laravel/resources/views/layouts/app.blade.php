<!DOCTYPE html>
<html>
<head>
    <title>Course d'orientation</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    <x-header />

    <main class="flex-grow">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>