<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Pastikan tabel users dan kolom role sudah ada sebelum membuat admin
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            if (!User::where('email', 'admin@example.com')->exists()) {
                User::create([
                    'name' => 'Administrator',
                    'email' => 'admin@example.com',
                    'password' => Hash::make('admin123'), // Ganti jika perlu
                    'role' => 'admin',
                ]);
            }
        }
    }
}
