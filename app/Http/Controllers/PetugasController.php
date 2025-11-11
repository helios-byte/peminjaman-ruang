<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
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
     * History peminjaman berdasarkan petugas yang memproses
     * dengan filter status
     */
   // app/Http/Controllers/PetugasController.php

public function history(Request $request)
{
    // ambil status dari query string, default 'all'
    $status = $request->query('status', 'all');

    // base query: hanya status disetujui atau ditolak, dan diproses oleh petugas ini
    $query = Peminjaman::with(['user', 'ruang', 'processedBy'])
        ->whereIn('status', ['disetujui', 'ditolak'])
        ->where('processed_by', Auth::id())
        ->orderByDesc('updated_at');

    // jika ingin melihat salah satu status spesifik, apply filter
    if ($status !== 'all') {
        // validasi sederhana supaya tidak ada injection atau nilai aneh
        if (in_array($status, ['disetujui', 'ditolak'])) {
            $query->where('status', $status);
        } else {
            // jika status tidak valid, kembalikan semua (atau bisa throw 404)
            $status = 'all';
        }
    }

    $history = $query->get();

    // kirimkan juga $status supaya view bisa menandai dropdown aktif
    return view('petugas.history', compact('history', 'status'));
}


    /**
     * Menyetujui peminjaman
     */
    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status' => 'disetujui',
            'processed_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Peminjaman telah disetujui.');
    }

    /**
     * Menolak peminjaman
     */
    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status' => 'ditolak',
            'processed_by' => Auth::id(),
        ]);

        return redirect()->back()->with('error', 'Peminjaman telah ditolak.');
    }
}
