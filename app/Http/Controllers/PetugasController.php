<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Ruang;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PetugasController extends Controller
{
    /**
     * Dashboard utama petugas
     */
    public function index()
    {
        $totalPeminjaman = Peminjaman::count();
        $pendingPeminjaman = Peminjaman::where('status', 'pending')->count();
        $approvedPeminjaman = Peminjaman::where('status', 'disetujui')->count();
        $rejectedPeminjaman = Peminjaman::where('status', 'ditolak')->count();

        $latestPeminjaman = Peminjaman::with(['user', 'ruang'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.petugas', compact(
            'totalPeminjaman',
            'pendingPeminjaman',
            'approvedPeminjaman',
            'rejectedPeminjaman',
            'latestPeminjaman'
        ));
    }

    /**
     * History peminjaman (disetujui & ditolak)
     */
    public function history()
    {
        $history = Peminjaman::with(['user', 'ruang'])
            ->whereIn('status', ['disetujui', 'ditolak'])
            ->orderByDesc('updated_at')
            ->get();

        return view('petugas.history', compact('history'));
    }

    /**
     * Menyetujui peminjaman
     */
    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'disetujui']);

        return redirect()->back()->with('success', 'Peminjaman telah disetujui.');
    }

    /**
     * Menolak peminjaman
     */
    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'ditolak']);

        return redirect()->back()->with('error', 'Peminjaman telah ditolak.');
    }
}
