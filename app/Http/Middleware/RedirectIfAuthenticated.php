<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $user = auth()->user();

        // 🔒 Jika user sudah login
        if ($user) {
            // Redirect otomatis sesuai role
            return match ($user->role) {
                'admin'   => redirect()->route('admin.dashboard'),
                'petugas' => redirect()->route('petugas.dashboard'),
                'peminjam'=> redirect()->route('peminjam.dashboard'),
                default   => redirect()->route('dashboard'),
            };
        }

        // 🚀 Kalau belum login, lanjut ke halaman login/register
        return $next($request);
    }
}
