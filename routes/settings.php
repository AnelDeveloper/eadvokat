<?php

use App\Http\Controllers\Settings\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('postavke', [ProfileController::class, 'edit'])->name('settings.edit');
    // Changing the address sends a verification e-mail, so it is throttled.
    Route::patch('postavke/profil', [ProfileController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('settings.profile.update');
    Route::patch('postavke/obavjestenja', [ProfileController::class, 'updateNotifications'])->name('settings.notifications.update');
    Route::put('postavke/lozinka', [ProfileController::class, 'updatePassword'])
        ->middleware('throttle:6,1')
        ->name('settings.password.update');
});
