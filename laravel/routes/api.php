<?php

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| This file defines all API routes for the application.
| All routes are versioned under the /api/v1 prefix.
| Routes are organized by functionality:
| - Authentication (register, login, logout)
| - Public read-only resources (raids, races, teams, clubs)
| - Protected resources (require Sanctum authentication)
|
*/

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RaceController;
use App\Http\Controllers\RaidController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

// ==================== API VERSION 1 ====================
// All API routes are prefixed with /api/v1 for versioning
// This allows future API changes without breaking existing integrations
Route::prefix('v1')->group(function () {
    // ==================== AUTHENTICATION ENDPOINTS ====================
    // These endpoints handle user authentication via API
    // Returns JWT tokens for authenticated sessions

    // Register new user account
    // Returns: User object with authentication token
    Route::post('/register', [RegisteredUserController::class, 'storeApi'])->name('api.register');

    // Authenticate user and create session
    // Returns: User object with authentication token
    Route::post('/login', [AuthenticatedSessionController::class, 'storeApi'])->name('api.login');

    // Logout user and invalidate token
    // Returns: Success message
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroyApi'])->name('api.logout');

    // ==================== PUBLIC READ-ONLY ENDPOINTS ====================
    // These endpoints are publicly accessible without authentication
    // Provides read-only access to core application data

    // RAIDS - Public read access to all raid events
    // Get list of all raids with optional filtering
    Route::get('/raids', [RaidController::class, 'indexApi'])->name('api.raids.index');

    // Get detailed information about a specific raid
    Route::get('/raids/{id}', [RaidController::class, 'showApi'])->name('api.raids.show');

    // RACES - Public read access to all race events
    // Get list of all races with optional filtering
    Route::get('/races', [RaceController::class, 'indexApi'])->name('api.races.index');

    // Get detailed information about a specific race
    Route::get('/races/{id}', [RaceController::class, 'showApi'])->name('api.races.show');

    // TEAMS - Public read access to all teams
    // Get list of all teams with member information
    Route::get('/teams', [TeamController::class, 'indexApi'])->name('api.teams.index');

    // Get detailed information about a specific team
    Route::get('/teams/{id}', [TeamController::class, 'showApi'])->name('api.teams.show');

    // CLUBS - Public read access to all clubs
    // Get list of all clubs with basic information
    Route::get('/clubs', [ClubController::class, 'indexApi'])->name('api.clubs.index');

    // Get detailed information about a specific club
    Route::get('/clubs/{id}', [ClubController::class, 'showApi'])->name('api.clubs.show');

    // USER SEARCH - Public search endpoint for autocomplete functionality
    // Search for users by name or email (used in team/club member addition)
    Route::get('/users/search', [TeamController::class, 'searchUsers'])->name('api.users.search');

    // ==================== PROTECTED ENDPOINTS ====================
    // These endpoints require authentication via Laravel Sanctum
    // Include bearer token in Authorization header: "Bearer {token}"
    Route::middleware('auth:sanctum')->group(function () {
        // ==================== RAID MANAGEMENT (Authenticated) ====================
        // Create, update, and delete raid events

        // Create a new raid event
        // Requires: Raid Organizer or Administrator role
        Route::post('/raids', [RaidController::class, 'storeApi'])->name('api.raids.store');

        // Update existing raid event
        // Requires: Raid owner or Administrator role
        Route::put('/raids/{raid}', [RaidController::class, 'updateApi'])->name('api.raids.update');

        // Delete raid event
        // Requires: Raid owner or Administrator role
        Route::delete('/raids/{raid}', [RaidController::class, 'destroyApi'])->name('api.raids.destroy');

        // ==================== RACE MANAGEMENT (Authenticated) ====================
        // Create, update, and delete race events

        // Create a new race within a raid
        // Requires: Race Organizer or Administrator role
        Route::post('/races', [RaceController::class, 'storeApi'])->name('api.races.store');

        // Update existing race details
        // Requires: Race owner or Administrator role
        Route::put('/races/{id}', [RaceController::class, 'updateApi'])->name('api.races.update');

        // Delete race
        // Requires: Race owner or Administrator role
        Route::delete('/races/{id}', [RaceController::class, 'destroyApi'])->name('api.races.destroy');

        // ==================== TEAM MANAGEMENT (Authenticated) ====================
        // Create teams and manage team membership

        // Create a new team
        // Any authenticated user can create a team
        Route::post('/teams', [TeamController::class, 'storeApi'])->name('api.teams.store');

        // Add member to existing team
        // Requires: Team owner or team responsible
        Route::post('/teams/{id}/members', [TeamController::class, 'addMemberApi'])->name('api.teams.addMember');

        // ==================== CLUB MANAGEMENT (Authenticated) ====================
        // Create and manage clubs, handle club membership

        // Create a new club
        // Requires: Club Manager or Administrator role
        Route::post('/clubs', [ClubController::class, 'storeApi'])->name('api.clubs.store');

        // Update club information
        // Requires: Club owner or Administrator role
        Route::put('/clubs/{id}', [ClubController::class, 'updateApi'])->name('api.clubs.update');

        // Delete club
        // Requires: Club owner or Administrator role
        Route::delete('/clubs/{id}', [ClubController::class, 'destroyApi'])->name('api.clubs.destroy');

        // Get list of club members
        // Requires: Club member, owner, or Administrator
        Route::get('/clubs/{id}/members', [ClubController::class, 'membersApi'])->name('api.clubs.members');

        // Add member to club
        // Requires: Club owner or Administrator role
        Route::post('/clubs/{id}/members', [ClubController::class, 'addMemberApi'])->name('api.clubs.addMember');

        // Remove member from club
        // Requires: Club owner or Administrator role
        Route::delete('/clubs/{id}/members/{userId}', [ClubController::class, 'removeMemberApi'])->name('api.clubs.removeMember');

        // ==================== USER PROFILE MANAGEMENT (Authenticated) ====================
        // Manage current user's profile information

        // Get current user's profile information
        Route::get('/user/profile', [ProfileController::class, 'showApi'])->name('api.profile.show');

        // Update current user's profile
        Route::put('/user/profile', [ProfileController::class, 'updateApi'])->name('api.profile.update');

        // Delete current user's account
        Route::delete('/user/profile', [ProfileController::class, 'destroyApi'])->name('api.profile.destroy');
    });
});
