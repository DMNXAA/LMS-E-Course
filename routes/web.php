<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\KursusController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\User\KursusController as UserKursusController;

// =====================
// ROUTE AWAL & DASHBOARD
// =====================
Route::get('/', fn () => view('auth.login'));

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// =====================
// ROUTE USER BIASA
// =====================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Kursus untuk user
    Route::get('/kursus', [UserKursusController::class, 'index'])->name('kursus.list');
    Route::get('/kursus/{kursus}', [UserKursusController::class, 'show'])->name('kursus.detail');
});

// =====================
// ROUTE ADMIN
// =====================
Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('transactions', TransaksiController::class);
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::match(['put', 'patch'], '/profile', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::resource('kursus', KursusController::class);
        Route::resource('users', UserController::class);
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/reports', [LaporanController::class, 'laporanDuplikat'])->name('reports.index');
        Route::get('/reports-alt', [ReportController::class, 'index'])->name('reports.alt');
        Route::view('/logs', 'admin.logs.index')->name('logs.index');
    });

// =====================
// ROUTE RESET PASSWORD ADMIN
// =====================
Route::get('/reset-admin-password', function () {
    $admin = User::where('email', 'admin@example.com')->first();

    if ($admin) {
        $admin->password = Hash::make('password123');
        $admin->save();
        return "Password admin berhasil direset ke: password123";
    } else {
        return "Admin dengan email admin@example.com tidak ditemukan.";
    }
});

// =====================
// AUTENTIKASI
// =====================
require __DIR__.'/auth.php';
