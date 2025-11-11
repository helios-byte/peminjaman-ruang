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

        $total = Peminjaman::where('user_id', $userId)->count();
        $pending = Peminjaman::where('user_id', $userId)->where('status', 'pending')->count();
        $disetujui = Peminjaman::where('user_id', $userId)->where('status', 'disetujui')->count();
        $ditolak = Peminjaman::where('user_id', $userId)->where('status', 'ditolak')->count();

        $latestPeminjaman = Peminjaman::where('user_id', $userId)
            ->with('ruang')
            ->latest()
            ->take(5)
            ->get();

        // 🔹 Tambahan jadwal booking (semua yang disetujui)
        $jadwalBooking = Peminjaman::where('status', 'disetujui')
            ->with('ruang')
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        return view('dashboard.peminjam', compact(
            'total',
            'pending',
            'disetujui',
            'ditolak',
            'latestPeminjaman',
            'jadwalBooking'
        ));
    }

    public function jadwalBooking()
    {
        $jadwalBooking = Peminjaman::where('status', 'disetujui')
            ->with('ruang')
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        return view('peminjam.jadwal_booking', compact('jadwalBooking'));
    }

    
    public function index()
    {
        $peminjamans = Peminjaman::where('user_id', auth()->id())
            ->with('ruang')
            ->latest()
            ->get();

        return view('peminjam.peminjaman.index', compact('peminjamans'));
    }

    public function ajukan()
    {
        $ruangs = Ruang::all();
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
