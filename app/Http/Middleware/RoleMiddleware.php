<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        // 🔒 Jika belum login
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // ✅ Jika role user sesuai dengan route yang diizinkan
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // 🚫 Jika role tidak sesuai, arahkan ke dashboard masing-masing
        $redirectRoutes = [
            'admin'   => 'admin.dashboard',
            'petugas' => 'petugas.dashboard',
            'peminjam'=> 'peminjam.dashboard',
        ];

        $dashboardRoute = $redirectRoutes[$user->role] ?? 'login';

        return redirect()->route($dashboardRoute)
            ->with('warning', 'Anda tidak memiliki akses ke halaman tersebut.');
    }
}
