<!DOCTYPE html>
<html>
<head>
    <title>Course d'orientation</title>
    
    {{-- 
        Laravel Vite Directive: 
        Loads the compiled CSS and JavaScript assets. 
        It handles hot module replacement (HMR) in development and optimization in production.
    --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            /* CSS Custom Properties (Variables):
               Defines the global color palette used throughout the application.
               Specific colors are assigned to user roles (Admin, Club, Raid...) for visual distinction.
            */
            --color-admin: #D32F2F;
            --color-club: #44843C;
            --color-course: #1976D2;
            --color-raid: #5D4037;
            --color-club-manager: #FBC02D;
            --color-warning: #F57C00;

            /* Semantic colors for UI feedback (Alerts, Toasts, etc.) */
            --color-success: #44843C;
            --color-danger: #D32F2F;
            --color-info: #1976D2;

            /* Interaction colors (e.g., hover states) */
            --color-club-dark: #2D5C28;

            /* Background utility colors */
            --bg-light: #FDF8F6;
            --bg-success-light: #E8F5E9;
            --bg-warning-light: #FFF9E5;
            --bg-danger-light: #FFEBEE;
            --bg-club-light: #F1F8E9;
        }
    </style>
</head>

{{-- 
    Layout Structure: 
    'min-h-screen' and 'flex-col' create a Sticky Footer layout.
    The footer will always stay at the bottom of the viewport, even if content is short.
--}}
<body class="min-h-screen flex flex-col">
    
    {{-- Header Component: Reusable Blade component for navigation --}}
    <x-header />

    {{-- 
        Main Content Area:
        'flex-grow' ensures this section takes up all available vertical space, pushing the footer down.
    --}}
    <main class="flex-grow">
        {{-- 
            Yield Directive:
            This is the placeholder where individual pages (child views) will inject their specific content 
            using @section('content').
        --}}
        @yield('content')
    </main>

    {{-- Footer Component: Reusable Blade component for the page footer --}}
    <x-footer />
</body>
</html>