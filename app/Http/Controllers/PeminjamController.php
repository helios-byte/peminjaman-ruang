<?php

namespace App\Http\Controllers;

use App\Models\JadwalReguler;
use App\Models\Peminjaman;
use App\Models\Ruang;

class PeminjamController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();

        $total = \App\Models\Peminjaman::where('user_id', $userId)->count();
        $pending = \App\Models\Peminjaman::where('user_id', $userId)
            ->where('status', 'pending')->count();
        $disetujui = \App\Models\Peminjaman::where('user_id', $userId)
            ->where('status', 'disetujui')->count();
        $ditolak = \App\Models\Peminjaman::where('user_id', $userId)
            ->where('status', 'ditolak')->count();

        $latestPeminjaman = \App\Models\Peminjaman::where('user_id', $userId)
            ->with('ruang')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.peminjam', compact(
            'total',
            'pending',
            'disetujui',
            'ditolak',
            'latestPeminjaman'
        ));
    }

    public function index()
    {
        $peminjamans = Peminjaman::where('user_id', auth()->id())
            ->with('ruang')
            ->latest()
            ->paginate(10);

        return view('peminjam.peminjaman.index', compact('peminjamans'));
    }

    public function ajukan()
    {
        $ruangs = Ruang::all(); // penting untuk dikirim ke view
        return view('peminjam.ajukan', compact('ruangs'));
    }

    public function history()
    {
        $latestPeminjaman = Peminjaman::where('user_id', auth()->id())
            ->with('ruang')
            ->latest()
            ->get();

        return view('peminjam.history', compact('latestPeminjaman'));
    }

    public function lihatJadwal()
    {
        $jadwals = JadwalReguler::with('ruang')->get();
        return view('peminjam.jadwal_reguler', compact('jadwals'));
    }
}
