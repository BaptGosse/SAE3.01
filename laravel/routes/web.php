<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
<<<<<<< laravel/routes/web.php
use App\Http\Controllers\ProfileController;
=======
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RaidController;
>>>>>>> laravel/routes/web.php

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/raid/{id}', [App\Http\Controllers\HomeController::class, 'show'])->name('raid.show');

Route::prefix('/auth')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
    Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);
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
});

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

Route::get('/my-results', [App\Http\Controllers\ResultsController::class, 'index'])->name('results')->middleware('auth');