<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!in_array($user->role, $roles)) {
            // Arahkan ke dashboard sesuai role-nya
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('warning', 'Anda dialihkan ke dashboard admin.');
            } elseif ($user->role === 'petugas') {
                return redirect()->route('petugas.dashboard')->with('warning', 'Anda dialihkan ke dashboard petugas.');
            } elseif ($user->role === 'peminjam') {
                return redirect()->route('peminjam.dashboard')->with('warning', 'Anda dialihkan ke dashboard peminjam.');
            }

            return redirect()->route('login')->with('error', 'Akses tidak diizinkan.');
        }

        return $next($request);
    }
}
