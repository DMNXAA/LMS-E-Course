<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            abort(403); // Belum login
        }

        $userRole = auth()->user()->role;

        // Cek apakah role user ada di array roles yang diterima
        if (!in_array($userRole, $roles)) {
            abort(403); // Role tidak cocok
        }

        return $next($request);
    }
}
