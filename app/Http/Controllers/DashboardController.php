<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Ruang;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    
    
    public function admin()
    {
        $totalRuangan = Ruang::count();
        $totalPeminjaman = Peminjaman::count();
        $pendingPeminjaman = Peminjaman::where('status', 'pending')->count();
        $totalUsers = User::count();
        $latestPeminjaman = Peminjaman::with(['user', 'ruang'])->latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'totalRuangan',
            'totalPeminjaman',
            'pendingPeminjaman',
            'totalUsers',
            'latestPeminjaman'
        ));
    }

    public function petugas()
    {
        $totalPeminjaman = Peminjaman::count();
        $pendingPeminjaman = Peminjaman::where('status', 'pending')->count();
        $approvedPeminjaman = Peminjaman::where('status', 'disetujui')->count();
        $latestPeminjaman = Peminjaman::with(['user', 'ruang'])->latest()->take(5)->get();

        return view('dashboard.petugas', compact(
            'totalPeminjaman',
            'pendingPeminjaman',
            'approvedPeminjaman',
            'latestPeminjaman'
        ));
    }

    public function peminjam()
    {
        $user = Auth::user();
        $userId = $user->id;

        $totalPeminjaman = Peminjaman::where('user_id', $userId)->count();
        $pendingPeminjaman = Peminjaman::where('user_id', $userId)->where('status', 'pending')->count();
        $approvedPeminjaman = Peminjaman::where('user_id', $userId)->where('status', 'disetujui')->count();
        $latestPeminjaman = Peminjaman::with('ruang')
            ->where('user_id', $userId)
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.peminjam', compact(
            'totalPeminjaman',
            'pendingPeminjaman',
            'approvedPeminjaman',
            'latestPeminjaman'
        ));
        
    }
}
