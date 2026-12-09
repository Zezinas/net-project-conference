<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\ConferenceController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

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

Route::post('/language', function (Request $request) {
    $locale = $request->input('locale');

    abort_unless(in_array($locale, ['en', 'lt'], true), 404);

    $request->session()->put('locale', $locale);

    return back();
})->name('language.switch');
