<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/register', [RegisteredUserController::class, 'storeApi'])->name('api.register');
    Route::post('/login', [AuthenticatedSessionController::class, 'storeApi'])->name('api.login');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroyApi'])->name('api.logout');
});
