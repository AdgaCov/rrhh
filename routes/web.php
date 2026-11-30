<?php

use App\Http\Controllers\Auth\CambiarPasswordController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('cambiar-password', [CambiarPasswordController::class, 'edit'])->name('password.cambiar');
    Route::put('cambiar-password', [CambiarPasswordController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('password.cambiar.update');

    Route::get('dashboard', DashboardController::class)->name('dashboard');
});

require __DIR__.'/settings.php';
