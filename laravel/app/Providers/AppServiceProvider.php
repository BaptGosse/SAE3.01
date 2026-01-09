<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * Application Service Provider
 *
 * The main service provider for the application. This is where you can register
 * application-level bindings, singletons, and perform bootstrapping tasks that
 * should run on every request.
 *
 * Service providers are the central place to configure your application. All core
 * services are bootstrapped through service providers.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * This method is called during the application's bootstrap process.
     * Use this to bind classes into the service container, register singletons,
     * or set up any other service registrations.
     *
     * Services registered here are available throughout the application.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * This method is called after all other service providers have been registered.
     * Use this to perform actions that should happen on every request, such as:
     * - Registering view composers
     * - Setting up event listeners
     * - Configuring third-party packages
     * - Defining model observers
     */
    public function boot(): void
    {
        //
    }
}
