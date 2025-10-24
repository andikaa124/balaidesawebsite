<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StrukturController;
use App\Http\Controllers\Admin\PerangkatController;
use App\Http\Controllers\Admin\PendudukController;
use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Struktur route aplikasi:
| 1. Publik (tanpa login)
| 2. Dashboard & Profile (login + verified)
| 3. Area Admin (khusus role admin)
| 4. Auth (login, register, lupa password, dll)
|
*/

// =======================================================
// 🔹 1. ROUTE PUBLIK (tanpa login)
// =======================================================

// Halaman utama
Route::get('/', [PublicController::class, 'index'])->name('home');

// Halaman daftar struktur organisasi (publik)
Route::get('/struktur', [PublicController::class, 'struktur'])->name('struktur.index');

// Halaman detail struktur organisasi (publik)
Route::get('/struktur/{id}', [PublicController::class, 'show'])->name('struktur.show');

// 🔸 Halaman Kontak Balai Desa (tambahan baru)
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');


// =======================================================
// 🔹 2. ROUTE DASHBOARD & PROFILE (hanya user login + verified)
// =======================================================
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard umum
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// =======================================================
// 🔹 3. ROUTE ADMIN AREA (khusus role admin)
// =======================================================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', AdminMiddleware::class])
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.admin');

        // CRUD Struktur Organisasi
        Route::resource('struktur', StrukturController::class);

        // CRUD Perangkat Desa
        Route::resource('perangkat', PerangkatController::class);

        // CRUD Penduduk
        Route::resource('penduduk', PendudukController::class);
    });


// =======================================================
// 🔹 4. ROUTE AUTH (login, register, lupa password, dll)
// =======================================================
require __DIR__ . '/auth.php';
