<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArisanController;
use App\Http\Controllers\BayarArisanController;
use App\Http\Controllers\PemenangArisanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\RiwayatController;


// Redirect root to login
Route::redirect('/', '/login');

// Rute untuk dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/riwayat', [RiwayatController::class, 'index'])
    ->middleware(['auth'])
    ->name('riwayat.index');



// Rute untuk autentikasi
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});

// Rute yang memerlukan autentikasi
Route::middleware('auth')->group(function () {
    // Rute profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Rute resource untuk Arisan
    Route::resource('arisan', ArisanController::class);

    // Rute resource untuk Bayar Arisan
    Route::resource('bayar_arisan', BayarArisanController::class);

    // Rute resource untuk Pemenang Arisan
    Route::resource('pemenang_arisan', PemenangArisanController::class);

    Route::post('/notifications/mark-as-read', function() {
        \Illuminate\Support\Facades\Auth::user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.markAsRead');
});

require __DIR__.'/auth.php';