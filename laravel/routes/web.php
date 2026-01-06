<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('/auth')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
    Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);
});

// Team routes
Route::middleware('auth')->group(function () {
    Route::get('/teams/create', [App\Http\Controllers\TeamController::class, 'create'])->name('teams.create');
    Route::post('/teams', [App\Http\Controllers\TeamController::class, 'store'])->name('teams.store');
    Route::get('/teams/{id}', [App\Http\Controllers\TeamController::class, 'show'])->name('teams.show');
});

// API routes for team member search
Route::get('/api/teams/search-users', [App\Http\Controllers\TeamController::class, 'searchUsers'])->middleware('auth');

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
