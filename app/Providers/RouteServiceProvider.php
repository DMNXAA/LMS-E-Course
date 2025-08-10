<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use App\Models\Kursus;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Tempat binding model ke route, atau pattern filter.
     */
    public function boot(): void
    {
        parent::boot();

        // Binding parameter {kursus} ke model Kursus
        Route::model('kursus', Kursus::class);
    }

    /**
     * Tempat mendaftarkan semua route aplikasi.
     */
    public function map(): void
    {
        $this->mapWebRoutes();
        $this->mapApiRoutes();
    }

    /**
     * Route untuk web (auth, halaman admin, user, dsb).
     */
    protected function mapWebRoutes(): void
    {
        Route::middleware('web')
            ->group(base_path('routes/web.php'));
    }

    /**
     * Route untuk API (biasanya `route/api.php`).
     */
    protected function mapApiRoutes(): void
    {
        Route::prefix('api')
            ->middleware('api')
            ->group(base_path('routes/api.php'));
    }
}
