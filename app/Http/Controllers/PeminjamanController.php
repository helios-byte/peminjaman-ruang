<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use App\Models\Ruang;

class PeminjamanController extends Controller
{
    /**
     * 🔹 Tampilkan daftar semua peminjaman (untuk admin/petugas)
     */
    public function index()
    {
        // Ambil semua data peminjaman beserta relasi user & ruang
        $peminjamans = Peminjaman::with(['user', 'ruang'])
            ->latest()
            ->get();

        if (auth()->user()->role === 'admin') {
            return view('peminjaman.index', compact('peminjamans'));
        }
        
        return view('petugas.peminjaman.index', compact('peminjamans'));
    }

    /**
     * 🔹 Simpan pengajuan dari peminjam (user)
     */
    public function store(Request $request)
{
    $request->validate([
        'ruang_id'    => 'required|exists:ruangs,id',
        'tanggal'     => [
            'required',
            'date',
            function ($attribute, $value, $fail) {
                $today = date('Y-m-d');
                $tomorrow = date('Y-m-d', strtotime('+1 day'));
                if ($value < $today || $value > $tomorrow) {
                    $fail('Tanggal hanya boleh hari ini atau besok.');
                }
            },
        ],
        'jam_mulai'   => 'required',
        'jam_selesai' => 'required|after:jam_mulai',
        'keperluan'   => 'required|string|max:255',
    ]);

    Peminjaman::create([
        'user_id'     => Auth::id(),
        'ruang_id'    => $request->ruang_id,
        'tanggal'     => $request->tanggal,
        'jam_mulai'   => $request->jam_mulai,
        'jam_selesai' => $request->jam_selesai,
        'keperluan'   => $request->keperluan,
        'status'      => 'pending',
    ]);
        return redirect()->route('peminjam.ajukan')->with('success', 'Peminjaman berhasil diajukan dan menunggu persetujuan.');
    }

    /**
     * 🔹 Approve pengajuan
     */
    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'disetujui']);

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman disetujui.');
        }
        return redirect()->route('petugas.peminjaman.index')->with('success', 'Peminjaman disetujui.');
    }

    /**
     * 🔹 Reject pengajuan
     */
    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'ditolak']);

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman ditolak.');
        }
        return redirect()->route('petugas.peminjaman.index')->with('success', 'Peminjaman ditolak.');
    }

    /**
     * 🔹 History semua peminjaman
     */
    public function history(Request $request)
    {
        $user = auth()->user();
        $query = \App\Models\Peminjaman::with(['user', 'ruang'])->latest();

        // Filter berdasarkan role
        if ($user->role === 'admin' || $user->role === 'petugas') {
            // Admin/Petugas melihat semua peminjaman yang sudah diputuskan
            $query->whereIn('status', ['disetujui', 'ditolak']);

            // Filter berdasarkan status jika ada
            if ($request->status && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            $history = $query->paginate(10);

            // Export PDF jika diminta
            if ($request->has('export')) {
                // TODO: Implement PDF export
                // return $this->exportToPDF($history);
            }

            // Return view sesuai role
            if ($user->role === 'admin') {
                return view('peminjaman.history', compact('history'));
            }
            
            return view('petugas.history.index', compact('history'));
        }

        // Peminjam hanya melihat peminjaman mereka sendiri
        $history = $query->where('user_id', $user->id)
                        ->paginate(10);

        return view('peminjam.history', ['latestPeminjaman' => $history]);
    }

    /**
     * Show regular schedule (jadwal) view — delegate to the existing view used by peminjam
     */
    public function jadwal()
    {
        $jadwals = \App\Models\JadwalReguler::with('ruang')->get();

        return view('peminjam.jadwal_reguler', compact('jadwals'));
    }

}
