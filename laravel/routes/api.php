<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RaceController;
use App\Http\Controllers\RaidController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Authentication routes
    Route::post('/register', [RegisteredUserController::class, 'storeApi'])->name('api.register');
    Route::post('/login', [AuthenticatedSessionController::class, 'storeApi'])->name('api.login');

    // Raids routes (public read)
    Route::get('/raids', [RaidController::class, 'indexApi'])->name('api.raids.index');
    Route::get('/raids/{id}', [RaidController::class, 'showApi'])->name('api.raids.show');

    // Races routes (public read)
    Route::get('/races', [RaceController::class, 'indexApi'])->name('api.races.index');
    Route::get('/races/{id}', [RaceController::class, 'showApi'])->name('api.races.show');

    // Teams routes (public read)
    Route::get('/teams', [TeamController::class, 'indexApi'])->name('api.teams.index');
    Route::get('/teams/{id}', [TeamController::class, 'showApi'])->name('api.teams.show');

    // Clubs routes (public read)
    Route::get('/clubs', [ClubController::class, 'indexApi'])->name('api.clubs.index');
    Route::get('/clubs/{id}', [ClubController::class, 'showApi'])->name('api.clubs.show');
    Route::get('/clubs/{id}/members', [ClubController::class, 'membersApi'])->name('api.clubs.members');

    // Search endpoint (public for autocomplete)
    Route::get('/users/search', [TeamController::class, 'searchUsers'])->name('api.users.search');

    // Protected routes (require authentication)
    Route::middleware('auth:web')->group(function () {
        // Logout (requires authentication)
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroyApi'])->name('api.logout');

        // Raids management
        Route::post('/raids', [RaidController::class, 'storeApi'])->name('api.raids.store');
        Route::put('/raids/{raid}', [RaidController::class, 'updateApi'])->name('api.raids.update');
        Route::delete('/raids/{raid}', [RaidController::class, 'destroyApi'])->name('api.raids.destroy');

        // Races management
        Route::post('/races', [RaceController::class, 'storeApi'])->name('api.races.store');
        Route::put('/races/{id}', [RaceController::class, 'updateApi'])->name('api.races.update');
        Route::delete('/races/{id}', [RaceController::class, 'destroyApi'])->name('api.races.destroy');

        // Teams management
        Route::post('/teams', [TeamController::class, 'storeApi'])->name('api.teams.store');
        Route::post('/teams/{id}/members', [TeamController::class, 'addMemberApi'])->name('api.teams.addMember');

        // Clubs management
        Route::post('/clubs', [ClubController::class, 'storeApi'])->name('api.clubs.store');
        Route::put('/clubs/{id}', [ClubController::class, 'updateApi'])->name('api.clubs.update');
        Route::delete('/clubs/{id}', [ClubController::class, 'destroyApi'])->name('api.clubs.destroy');
        Route::post('/clubs/{id}/members', [ClubController::class, 'addMemberApi'])->name('api.clubs.addMember');
        Route::delete('/clubs/{id}/members/{userId}', [ClubController::class, 'removeMemberApi'])->name('api.clubs.removeMember');

        // User profile management
        Route::get('/user/profile', [ProfileController::class, 'showApi'])->name('api.profile.show');
        Route::put('/user/profile', [ProfileController::class, 'updateApi'])->name('api.profile.update');
        Route::delete('/user/profile', [ProfileController::class, 'destroyApi'])->name('api.profile.destroy');
    });
});
