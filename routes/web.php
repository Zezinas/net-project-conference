<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\ConferenceController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthenticationController::class, 'create'])
    ->name('login');

Route::post('/login', [AuthenticationController::class, 'store'])
    ->name('login.store');

Route::post('/logout', [AuthenticationController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/', [ConferenceController::class, 'index'])
    ->name('conferences.index');

Route::middleware('auth')->group(function () {
    Route::get('/conferences/create', [ConferenceController::class, 'create'])
        ->name('conferences.create');

    Route::post('/conferences', [ConferenceController::class, 'store'])
        ->name('conferences.store');

    Route::get('/conferences/{conference}/edit', [ConferenceController::class, 'edit'])
        ->name('conferences.edit');

    Route::put('/conferences/{conference}', [ConferenceController::class, 'update'])
        ->name('conferences.update');

    Route::delete('/conferences/{conference}', [ConferenceController::class, 'destroy'])
        ->name('conferences.destroy');
});

Route::get('/conferences/{conference}', [ConferenceController::class, 'show'])
    ->name('conferences.show');
