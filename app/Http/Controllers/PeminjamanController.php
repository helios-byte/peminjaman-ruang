<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use App\Models\Ruang;

class PeminjamanController extends Controller
{
    /**
     * 🔹 Form & daftar peminjaman oleh peminjam (user)
     */
   public function indexPeminjam()
{
    $ruangan = Ruang::all();
    $peminjamans = Peminjaman::where('user_id', Auth::id())
        ->with('ruang')
        ->latest()
        ->get();

    return view('peminjam.peminjaman.index', compact('ruangan', 'peminjamans'));
}

public function ajukan($ruang_id = null)
{
    $ruangs = Ruang::all();
    $selectedRuang = $ruang_id ? Ruang::find($ruang_id) : null;
    return view('peminjam.ajukan', compact('ruangs', 'selectedRuang'));
}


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

    // ✅ Kembali ke halaman index (karena ajukan sudah selesai)
    return redirect()->route('peminjam.peminjaman.index')
        ->with('success', 'Pengajuan peminjaman berhasil dikirim!');
}

    /**
     * 🔹 Daftar semua peminjaman (untuk admin / petugas)
     */
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'ruang'])->latest();

        // Filter status
        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Pencarian (id, user, ruang)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', '%' . $search . '%')
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'LIKE', '%' . $search . '%');
                    })
                    ->orWhereHas('ruang', function ($q) use ($search) {
                        $q->where('nama_ruang', 'LIKE', '%' . $search . '%');
                    });
            });
        }

        $peminjamans = $query->get();

        if (auth()->user()->role === 'admin') {
            return view('peminjaman.admin.index', compact('peminjamans'));
        }

        return view('petugas.peminjaman.index', compact('peminjamans'));
    }
public function search(Request $request)
{
    $query = $request->get('q'); // Ambil query dari AJAX

    $results = Peminjaman::with(['user', 'ruang'])
        ->where(function ($qBuilder) use ($query) {
            $qBuilder->whereHas('user', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('ruang', function ($q) use ($query) {
                $q->where('nama_ruang', 'LIKE', "%{$query}%");
            })
            ->orWhere('tanggal', 'LIKE', "%{$query}%");
        })
        ->latest()
        ->take(10)
        ->get();

    // Kirim data JSON ke AJAX
    return response()->json($results);
}

    /**
     * 🔹 Setujui peminjaman
     */
    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status' => 'disetujui',
            'processed_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Peminjaman disetujui.');
    }

    /**
     * 🔹 Tolak peminjaman
     */
    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status' => 'ditolak',
            'processed_by' => Auth::id(),
        ]);

        return redirect()->back()->with('error', 'Peminjaman ditolak.');
    }

    /**
     * 🔹 History peminjaman (admin/petugas/peminjam)
     */
    public function history(Request $request)
    {
        $user = auth()->user();
        $status = $request->query('status', 'all');

        $query = Peminjaman::with(['user', 'ruang', 'processedBy'])
            ->whereIn('status', ['disetujui', 'ditolak'])
            ->orderByDesc('updated_at');

        if ($status !== 'all' && in_array($status, ['disetujui', 'ditolak'])) {
            $query->where('status', $status);
        }

        if (in_array($user->role, ['admin', 'petugas'])) {
            $history = $query->get();

            if ($user->role === 'admin') {
                return view('peminjaman.admin.history', compact('history', 'status'));
            }

            return view('petugas.history', compact('history', 'status'));
        }

        $history = $query->where('user_id', $user->id)->get();
        return view('peminjam.history', compact('history', 'status'));
    }

    /**
     * 🔹 Jadwal reguler
     */
    public function jadwal()
    {
        $jadwals = \App\Models\JadwalReguler::with('ruang')->get();
        return view('peminjam.jadwal_reguler', compact('jadwals'));
    }
}
