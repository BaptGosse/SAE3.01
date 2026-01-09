<?php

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

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/raid/{id}', [App\Http\Controllers\HomeController::class, 'show'])->name('raid.show');
Route::get('/raids/{id}/stats', [RaidController::class, 'stats'])->name('raids.stats');
Route::get('/organizer/raids', [App\Http\Controllers\RaidController::class, 'organizerIndex'])->name('raids.organizer');
Route::get('/race/{race}/edit', [RaceController::class, 'edit'])->name('race.edit');
Route::put('/race/{race}', [RaceController::class, 'update'])->name('race.update');



Route::prefix('/auth')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
    Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::resource('raids', RaidController::class)->except(['show']);
});

Route::get('/api/raids/search-organizers', [RaidController::class, 'searchOrganizers'])->middleware('auth');

Route::get('/logs/{file}', function (string $file) {
    if ($file === 'laravel') {
        $content = Storage::disk('laravelLog')->get('laravel.log');

        return view('log', [
            'file' => 'laravel.log',
            'content' => $content,
            'route' => route('logs.delete', ['disk' => 'laravelLog', 'file' => 'laravel.log']),
        ]);
    } else {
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

Route::post('/logs/{disk}/{file}/delete', function (string $disk, string $file) {
    Storage::disk($disk)->delete($file);

    return Redirect::back();
})->name('logs.delete');

Route::prefix('/race')->as('race.')->group(function () {
    Route::get('/participate/{id}', [App\Http\Controllers\SignupRaceController::class, 'show'])->name('signup');
    Route::post('/participate/{id}/register', [SignupRaceController::class, 'register'])
        ->name('register');

    Route::post('/participate/{id}/register-team', [SignupRaceController::class, 'registerTeam'])
        ->name('register.team');
})->middleware('auth');

// Team routes
Route::middleware('auth')->group(function () {
    Route::get('/teams', [App\Http\Controllers\TeamController::class, 'index'])->name('teams.index');
    Route::get('/teams/create', [App\Http\Controllers\TeamController::class, 'create'])->name('teams.create');
    Route::post('/teams', [App\Http\Controllers\TeamController::class, 'store'])->name('teams.store');
    Route::post('/teams/update-pps', [App\Http\Controllers\TeamController::class, 'updatePps'])->name('teams.update-pps');
    Route::post('/teams/{teamId}/add-member', [App\Http\Controllers\TeamController::class, 'addMember'])->name('teams.add-member');
    Route::post('/teams/{teamId}/member/{userId}/update-pps', [App\Http\Controllers\TeamController::class, 'updateMemberPps'])->name('teams.update-member-pps');
    Route::post('/teams/{teamId}/update-responsibles', [App\Http\Controllers\TeamController::class, 'updateResponsibles'])->name('teams.update-responsibles');
    Route::get('/teams/{id}', [App\Http\Controllers\TeamController::class, 'show'])->name('teams.show');
});

// API routes for team member search
Route::get('/api/teams/search-users', [App\Http\Controllers\TeamController::class, 'searchUsers'])->middleware('auth');

Route::prefix('/admin')->as('admin.')->middleware(['auth', 'role:Administrateur'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/clubs', [AdminController::class, 'storeClub'])->name('clubs.store');
    Route::delete('/clubs/{id}', [AdminController::class, 'destroyClub'])->name('clubs.destroy');
    Route::get('/users-management', [App\Http\Controllers\UserManagementController::class, 'index'])->name('users-management');
    Route::get('/users/{userId}/edit', [App\Http\Controllers\UserManagementController::class, 'edit'])->name('users.edit');
    Route::get('/users/{userId}/check-responsibilities', [App\Http\Controllers\UserManagementController::class, 'checkResponsibilities'])->name('users.check-responsibilities');
    Route::get('/users/{userId}/owned-clubs', [App\Http\Controllers\UserManagementController::class, 'getOwnedClubs'])->name('users.owned-clubs');
    Route::get('/users/{userId}/clubs/{clubId}/check-ownership', [App\Http\Controllers\UserManagementController::class, 'checkClubOwnership'])->name('users.clubs.check-ownership');
    Route::put('/users/{userId}', [App\Http\Controllers\UserManagementController::class, 'update'])->name('users.update');
    Route::delete('/users/{userId}', [App\Http\Controllers\UserManagementController::class, 'destroy'])->name('users.destroy');
    Route::put('/users/{userId}/roles', [App\Http\Controllers\UserManagementController::class, 'updateRoles'])->name('users.roles.update');
    Route::post('/users/{userId}/clubs', [App\Http\Controllers\UserManagementController::class, 'addClub'])->name('users.clubs.add');
    Route::delete('/users/{userId}/clubs/{clubId}', [App\Http\Controllers\UserManagementController::class, 'removeClub'])->name('users.clubs.remove');
    Route::put('/users/{userId}/clubs/{clubId}', [App\Http\Controllers\UserManagementController::class, 'updateClubLicense'])->name('users.clubs.update');
});

Route::middleware('auth')->group(function () {
    // Display profile
    Route::get('/dashboard', [ProfileController::class, 'show'])->name('dashboard');

    // Update profile
    Route::get('/dashboard/modifier', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/dashboard', [ProfileController::class, 'update'])->name('profile.update');

    // Remove account
    Route::delete('/dashboard', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('raids', RaidController::class)->except(['show']);

    // Club Member Management
    Route::controller(App\Http\Controllers\ClubMemberController::class)->prefix('club/members')->as('club.members.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/edit/{club}', 'edit')->name('edit');
        Route::patch('/update/{club}', 'updateClub')->name('update');
        Route::patch('/{user}/approve', 'approve')->name('approve');
        Route::delete('/{user}/reject', 'reject')->name('reject');
    });
});

// My Races - Page de gestion des courses
Route::middleware('auth')->group(function () {
    Route::get('/my-races', [MyRacesController::class, 'index'])->name('my-races.index');
});

// Race Validation Routes
Route::middleware('auth')->prefix('/race')->as('race.')->group(function () {
    // Admin dashboard (backward compatibility)
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // #12 - Vérification et génération des dossards
    Route::get('/{raceId}/validation', [RaceValidationController::class, 'showValidation'])
        ->name('validation');
    Route::post('/{raceId}/generate-bibs', [RaceValidationController::class, 'generateBibs'])
        ->name('generate-bibs');

    // #13 - Validation des dossiers le jour J
    Route::get('/{raceId}/day-validation', [RaceValidationController::class, 'showDayValidation'])
        ->name('day-validation');
    Route::patch('/team/{teamId}/validation', [RaceValidationController::class, 'updateTeamValidation'])
        ->name('update-team-validation');

    // #14 - Distribution des dossards
    Route::get('/{raceId}/bib-distribution', [RaceValidationController::class, 'showBibDistribution'])
        ->name('bib-distribution');
    Route::post('/team/{teamId}/distribute-bib', [RaceValidationController::class, 'distributeBib'])
        ->name('distribute-bib');

    // Gestion des résultats
    Route::get('/{raceId}/results', [RaceResultsController::class, 'index'])
        ->name('results.index');
    Route::post('/team/{teamId}/results', [RaceResultsController::class, 'update'])
        ->name('results.update');

    // IMPORTANT: Routes CSV avec les bons paramètres
    Route::post('/{raceId}/results/import-csv', [RaceResultsController::class, 'importCsv'])
        ->name('results.import-csv');
    Route::get('/{raceId}/results/download-template', [RaceResultsController::class, 'downloadTemplate'])
        ->name('results.download-template');

    // Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    // Route::post('/admin/clubs', [AdminController::class, 'storeClub'])->name('admin.clubs.store');
    // Route::get('/api/teams/search-users', [AdminController::class, 'searchUsers']);
});

Route::get('/race/create', [RaceController::class, 'create'])->name('race.create');
Route::post('/race/store', [RaceController::class, 'store'])->name('race.store');

Route::post('/race/signup', [RaceController::class, 'signup'])->name('race.signup');
