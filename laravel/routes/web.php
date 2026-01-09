<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file defines all web routes for the application.
| Routes are organized by functionality and access control:
| - Public routes (accessible to all visitors)
| - Authentication routes (login, register, logout)
| - Protected routes (require authentication)
| - Admin routes (require Administrator role)
|
*/

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyRacesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RaceController;
use App\Http\Controllers\RaceResultsController;
use App\Http\Controllers\RaceValidationController;
use App\Http\Controllers\RaidController;
use App\Http\Controllers\SignupRaceController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// ==================== PUBLIC ROUTES ====================
// These routes are accessible to all visitors without authentication
// Features: Home page, raid display, race information, statistics

// Homepage - displays list of available raids
Route::get('/', [HomeController::class, 'index'])->name('home');

// Raid detail page - shows information about a specific raid
Route::get('/raid/{id}', [App\Http\Controllers\HomeController::class, 'show'])->name('raid.show');

// Raid statistics page - displays statistics for a specific raid
Route::get('/raids/{id}/stats', [RaidController::class, 'stats'])->name('raids.stats');

// Organizer raids list - displays raids organized by the current user
Route::get('/organizer/raids', [App\Http\Controllers\RaidController::class, 'organizerIndex'])->name('raids.organizer');

// Race edit page - displays form to edit a race
Route::get('/race/{race}/edit', [RaceController::class, 'edit'])->name('race.edit');

// Update race - processes race update form submission
Route::put('/race/{race}', [RaceController::class, 'update'])->name('race.update');

// ==================== AUTHENTICATION ROUTES ====================
// These routes handle user authentication (login, register, logout)
// All routes are prefixed with /auth
Route::prefix('/auth')->group(function () {
    // Display login form
    Route::get('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');

    // Process login form submission - authenticates user credentials
    Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);

    // Logout user and destroy session
    Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Display registration form for new users
    Route::get('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');

    // Process registration form - creates new user account
    Route::post('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);
});

// ==================== PROTECTED RAID MANAGEMENT ====================
// These routes require authentication to create, update, and delete raids
Route::middleware('auth')->group(function () {
    // RESTful resource routes for raids (index, create, store, edit, update, destroy)
    // The 'show' route is excluded because it's defined as a public route above
    Route::resource('raids', RaidController::class)->except(['show']);
});

// API endpoint to search for raid organizers (used for autocomplete)
// Requires authentication to prevent abuse
Route::get('/api/raids/search-organizers', [RaidController::class, 'searchOrganizers'])->middleware('auth');

// ==================== LOG VIEWER ROUTES ====================
// These routes provide a web interface to view application logs
// Used for debugging and monitoring during development

// Display log file contents in the browser
// Supports both Laravel logs and custom application logs
Route::get('/logs/{file}', function (string $file) {
    // Handle Laravel's main application log
    if ($file === 'laravel') {
        $content = Storage::disk('laravelLog')->get('laravel.log');

        return view('log', [
            'file' => 'laravel.log',
            'content' => $content,
            'route' => route('logs.delete', ['disk' => 'laravelLog', 'file' => 'laravel.log']),
        ]);
    } else {
        // Handle custom application log files
        Log::debug('accessing log path : '.Storage::disk('log')->path("$file.log"));
        if (Storage::disk('log')->exists("$file.log")) {
            Log::debug('exists : OK');
            $content = Storage::disk('log')->get("$file.log");

            return view('log', [
                'file' => "$file.log",
                'content' => $content,
                'route' => null,
            ]);
        } else {
            Log::debug('exists : OK');

            return "<h1>$file.log</h1><p style='color:red'>Not Found</p>";
        }
    }
});

// Delete a specific log file
// Allows clearing logs through the web interface
Route::post('/logs/{disk}/{file}/delete', function (string $disk, string $file) {
    Storage::disk($disk)->delete($file);

    return Redirect::back();
})->name('logs.delete');

// ==================== RACE PARTICIPATION / SIGNUP ROUTES ====================
// These routes handle user registration for races (individual and team signups)
// All routes require authentication and are prefixed with /race
Route::prefix('/race')->as('race.')->group(function () {
    // Display race signup form showing race details and registration options
    Route::get('/participate/{id}', [App\Http\Controllers\SignupRaceController::class, 'show'])->name('signup');

    // Process individual participant registration for a race
    // Validates participant data and creates race registration
    Route::post('/participate/{id}/register', [SignupRaceController::class, 'register'])
        ->name('register');

    // Process team registration for a race
    // Handles team creation and member assignments
    Route::post('/participate/{id}/register-team', [SignupRaceController::class, 'registerTeam'])
        ->name('register.team');
})->middleware('auth');

// ==================== TEAM MANAGEMENT ROUTES ====================
// These routes handle team creation, member management, and team profiles
// All routes require authentication
Route::middleware('auth')->group(function () {
    // Display list of all teams
    Route::get('/teams', [App\Http\Controllers\TeamController::class, 'index'])->name('teams.index');

    // Display form to create a new team
    Route::get('/teams/create', [App\Http\Controllers\TeamController::class, 'create'])->name('teams.create');

    // Process team creation form submission
    Route::post('/teams', [App\Http\Controllers\TeamController::class, 'store'])->name('teams.store');

    // Update team's PPS (Production Points Sportifs) score
    Route::post('/teams/update-pps', [App\Http\Controllers\TeamController::class, 'updatePps'])->name('teams.update-pps');

    // Add a new member to an existing team
    Route::post('/teams/{teamId}/add-member', [App\Http\Controllers\TeamController::class, 'addMember'])->name('teams.add-member');

    // Update individual team member's PPS score
    Route::post('/teams/{teamId}/member/{userId}/update-pps', [App\Http\Controllers\TeamController::class, 'updateMemberPps'])->name('teams.update-member-pps');

    // Update team responsible members (team leaders/managers)
    Route::post('/teams/{teamId}/update-responsibles', [App\Http\Controllers\TeamController::class, 'updateResponsibles'])->name('teams.update-responsibles');

    // Display team profile and details
    Route::get('/teams/{id}', [App\Http\Controllers\TeamController::class, 'show'])->name('teams.show');
});

// API endpoint to search for users to add to teams (used for autocomplete)
Route::get('/api/teams/search-users', [App\Http\Controllers\TeamController::class, 'searchUsers'])->middleware('auth');

// ==================== ADMIN ROUTES ====================
// These routes are restricted to users with the "Administrateur" role
// Provides system-wide management capabilities for users and clubs
// All routes are prefixed with /admin and require both auth and role:Administrateur middleware
Route::prefix('/admin')->as('admin.')->middleware(['auth', 'role:Administrateur'])->group(function () {
    // Display admin dashboard with system overview
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Create a new club
    Route::post('/clubs', [AdminController::class, 'storeClub'])->name('clubs.store');

    // Delete a club (handles member reassignments)
    Route::delete('/clubs/{id}', [AdminController::class, 'destroyClub'])->name('clubs.destroy');

    // Display user management interface with list of all users
    Route::get('/users-management', [App\Http\Controllers\UserManagementController::class, 'index'])->name('users-management');

    // Display form to edit user details
    Route::get('/users/{userId}/edit', [App\Http\Controllers\UserManagementController::class, 'edit'])->name('users.edit');

    // Check if user has any responsibilities (races, raids, clubs) before role changes
    Route::get('/users/{userId}/check-responsibilities', [App\Http\Controllers\UserManagementController::class, 'checkResponsibilities'])->name('users.check-responsibilities');

    // Get list of clubs owned by a specific user
    Route::get('/users/{userId}/owned-clubs', [App\Http\Controllers\UserManagementController::class, 'getOwnedClubs'])->name('users.owned-clubs');

    // Check if user is the owner of a specific club
    Route::get('/users/{userId}/clubs/{clubId}/check-ownership', [App\Http\Controllers\UserManagementController::class, 'checkClubOwnership'])->name('users.clubs.check-ownership');

    // Update user information (name, email, etc.)
    Route::put('/users/{userId}', [App\Http\Controllers\UserManagementController::class, 'update'])->name('users.update');

    // Delete user account (handles responsibility transfers)
    Route::delete('/users/{userId}', [App\Http\Controllers\UserManagementController::class, 'destroy'])->name('users.destroy');

    // Update user's roles (Administrateur, Responsable Club, etc.)
    Route::put('/users/{userId}/roles', [App\Http\Controllers\UserManagementController::class, 'updateRoles'])->name('users.roles.update');

    // Add user to a club with license information
    Route::post('/users/{userId}/clubs', [App\Http\Controllers\UserManagementController::class, 'addClub'])->name('users.clubs.add');

    // Remove user from a club
    Route::delete('/users/{userId}/clubs/{clubId}', [App\Http\Controllers\UserManagementController::class, 'removeClub'])->name('users.clubs.remove');

    // Update user's license information for a specific club
    Route::put('/users/{userId}/clubs/{clubId}', [App\Http\Controllers\UserManagementController::class, 'updateClubLicense'])->name('users.clubs.update');
});

// ==================== USER PROFILE & DASHBOARD ROUTES ====================
// These routes allow authenticated users to manage their personal profiles
// All routes require authentication
Route::middleware('auth')->group(function () {
    // Display user dashboard with profile information
    Route::get('/dashboard', [ProfileController::class, 'show'])->name('dashboard');

    // Display form to edit user profile
    Route::get('/dashboard/modifier', [ProfileController::class, 'edit'])->name('profile.edit');

    // Update user profile information
    Route::patch('/dashboard', [ProfileController::class, 'update'])->name('profile.update');

    // Delete user account (requires confirmation)
    Route::delete('/dashboard', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // RESTful resource routes for raids (duplicate - already defined above)
    Route::resource('raids', RaidController::class)->except(['show']);

    // ==================== CLUB MEMBER MANAGEMENT ROUTES ====================
    // These routes allow club managers to manage their club members
    // Handles member approval, rejection, and club information updates
    Route::controller(App\Http\Controllers\ClubMemberController::class)->prefix('club/members')->as('club.members.')->group(function () {
        // Display list of clubs managed by current user with pending member requests
        Route::get('/', 'index')->name('index');

        // Display form to edit club information
        Route::get('/edit/{club}', 'edit')->name('edit');

        // Update club information
        Route::patch('/update/{club}', 'updateClub')->name('update');

        // Approve a pending member request
        Route::patch('/{user}/approve', 'approve')->name('approve');

        // Reject a pending member request
        Route::delete('/{user}/reject', 'reject')->name('reject');
    });
});

// ==================== MY RACES ROUTES ====================
// This route displays the race management page for race organizers
// Shows all races managed by the current user
Route::middleware('auth')->group(function () {
    // Display list of races managed by current user
    Route::get('/my-races', [MyRacesController::class, 'index'])->name('my-races.index');
});

// ==================== RACE VALIDATION & RESULTS WORKFLOW ====================
// These routes handle the complete race day workflow for race organizers
// Workflow: Validation → Bib Generation → Day Validation → Bib Distribution → Results Entry
// All routes require authentication and are prefixed with /race
Route::middleware('auth')->prefix('/race')->as('race.')->group(function () {
    // Admin dashboard (backward compatibility - redirects to main admin dashboard)
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // STEP 1: Pre-race validation and bib number generation (#12)
    // Display registration validation page showing all registered teams
    Route::get('/{raceId}/validation', [RaceValidationController::class, 'showValidation'])
        ->name('validation');

    // Generate bib numbers for validated teams
    // Assigns sequential bib numbers based on registration order
    Route::post('/{raceId}/generate-bibs', [RaceValidationController::class, 'generateBibs'])
        ->name('generate-bibs');

    // STEP 2: Race day registration validation (#13)
    // Display interface to validate teams on race day (check documents, payment, etc.)
    Route::get('/{raceId}/day-validation', [RaceValidationController::class, 'showDayValidation'])
        ->name('day-validation');

    // Update team validation status on race day
    // Marks team as validated and ready to receive bib
    Route::patch('/team/{teamId}/validation', [RaceValidationController::class, 'updateTeamValidation'])
        ->name('update-team-validation');

    // STEP 3: Bib distribution (#14)
    // Display interface to track bib distribution to validated teams
    Route::get('/{raceId}/bib-distribution', [RaceValidationController::class, 'showBibDistribution'])
        ->name('bib-distribution');

    // Mark bib as distributed to team
    // Records when team physically receives their bib number
    Route::post('/team/{teamId}/distribute-bib', [RaceValidationController::class, 'distributeBib'])
        ->name('distribute-bib');

    // STEP 4: Race results management
    // Display results entry interface for race organizers
    Route::get('/{raceId}/results', [RaceResultsController::class, 'index'])
        ->name('results.index');

    // Update individual team result (finish time, placement, etc.)
    Route::post('/team/{teamId}/results', [RaceResultsController::class, 'update'])
        ->name('results.update');

    // Import race results from CSV file (bulk upload)
    // Accepts CSV with team IDs and finish times
    Route::post('/{raceId}/results/import-csv', [RaceResultsController::class, 'importCsv'])
        ->name('results.import-csv');

    // Download CSV template for bulk results import
    // Provides correctly formatted template with headers and sample data
    Route::get('/{raceId}/results/download-template', [RaceResultsController::class, 'downloadTemplate'])
        ->name('results.download-template');
});

// ==================== RACE CREATION ROUTES ====================
// These routes allow race organizers to create new races
// Display form to create a new race
Route::get('/race/create', [RaceController::class, 'create'])->name('race.create');

// Process race creation form submission
Route::post('/race/store', [RaceController::class, 'store'])->name('race.store');

// Legacy race signup route (consider using race.register instead)
Route::post('/race/signup', [RaceController::class, 'signup'])->name('race.signup');
