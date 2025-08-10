<?php

use Illuminate\Support\Facades\Route;

// Route ke dashboard admin
Route::get('/dashboard', function () {
    return view('admin.dashboard'); // Lokasi: resources/views/admin/dashboard.blade.php
})->middleware(['auth', 'verified'])->name('dashboard');
