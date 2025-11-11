<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Dompdf\Dompdf;
use Dompdf\Options;

class LaporanController extends Controller
{
    /**
     * 🔹 Menampilkan halaman laporan dengan filter tanggal.
     */
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'ruang'])->latest();

        // ✅ Filter opsional berdasarkan tanggal
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal', [$request->tanggal_awal, $request->tanggal_akhir]);
        }

        $peminjaman = $query->get();

        return view('laporan.index', [
            'peminjaman' => $peminjaman,
            'role' => Auth::user()->role,
        ]);
    }

    /**
     * 🔹 Generate file PDF laporan peminjaman.
     */
    public function generate(Request $request)
    {
        $query = Peminjaman::with(['user', 'ruang'])->latest();

        // ✅ Filter tanggal (supaya hasil PDF sesuai filter halaman)
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal', [$request->tanggal_awal, $request->tanggal_akhir]);
        }

        $peminjaman = $query->get();

        // ✅ Konfigurasi Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $html = view('laporan.pdf', compact('peminjaman'))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->stream('laporan-peminjaman.pdf', ['Attachment' => false]);
    }
}
