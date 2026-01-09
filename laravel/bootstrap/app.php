<?php

/*
|--------------------------------------------------------------------------
| Application Bootstrap Configuration
|--------------------------------------------------------------------------
|
| This file is the central configuration point for the Laravel application.
| It configures routing, middleware, and exception handling.
| This is Laravel 11's streamlined application structure.
|
*/

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Create and configure the Laravel application instance
return Application::configure(basePath: dirname(__DIR__))
    // ==================== ROUTING CONFIGURATION ====================
    // Register application route files and health check endpoint
    ->withRouting(
        web: __DIR__.'/../routes/web.php',        // Web routes with session/CSRF protection
        api: __DIR__.'/../routes/api.php',        // API routes with rate limiting
        commands: __DIR__.'/../routes/console.php', // Artisan console commands
        health: '/up',                             // Health check endpoint for monitoring
    )
    // ==================== MIDDLEWARE CONFIGURATION ====================
    // Register middleware aliases for use in route definitions
    ->withMiddleware(function (Middleware $middleware): void {
        // Register custom middleware aliases
        $middleware->alias([
            // Role-based access control middleware
            // Usage: Route::middleware('role:Administrateur')
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    // ==================== EXCEPTION HANDLING CONFIGURATION ====================
    // Configure how the application handles exceptions and errors
    ->withExceptions(function (Exceptions $exceptions): void {
        // Custom exception handling can be added here
        // Example: Report specific exceptions to external services
        // Example: Customize error responses for API routes
    })->create();
