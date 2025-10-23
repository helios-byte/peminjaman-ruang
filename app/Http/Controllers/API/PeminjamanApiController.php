<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Ruang;
use Illuminate\Support\Facades\Validator;

class PeminjamanApiController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ruang_id' => 'required|exists:ruangs,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'keperluan' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cek apakah jadwal bentrok
        $conflict = Peminjaman::where('ruang_id', $request->ruang_id)
            ->where('tanggal', $request->tanggal)
            ->where(function ($query) use ($request) {
                $query->whereBetween('jam_mulai', [$request->jam_mulai, $request->jam_selesai])
                      ->orWhereBetween('jam_selesai', [$request->jam_mulai, $request->jam_selesai]);
            })
            ->exists();

        if ($conflict) {
            return response()->json([
                'status' => false,
                'message' => 'Jadwal bentrok pada waktu tersebut.'
            ], 409);
        }

        // Simpan data peminjaman
        $peminjaman = Peminjaman::create([
            'user_id' => $request->user()->id, // ambil dari token login
            'ruang_id' => $request->ruang_id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'keperluan' => $request->keperluan,
            'status' => 'pending'
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Peminjaman berhasil diajukan.',
            'data' => $peminjaman
        ], 201);
    }

    /**
     * Return regular schedules (jadwal) for API consumers
     */
    public function jadwal()
    {
        $jadwals = \App\Models\JadwalReguler::with('ruang')->get();

        return response()->json([
            'status' => true,
            'data' => $jadwals,
        ]);
    }

    /**
     * Minimal dashboard payload for API - keep simple
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $data = [
            'user' => $user,
            'total_peminjaman' => \App\Models\Peminjaman::count(),
            'pending' => \App\Models\Peminjaman::where('status', 'pending')->count(),
        ];

        return response()->json(['status' => true, 'data' => $data]);
    }

    /**
     * History for API
     */
    public function history(Request $request)
    {
        $user = $request->user();

        $history = \App\Models\Peminjaman::where('user_id', $user->id)
            ->with('ruang')
            ->latest()
            ->get();

        return response()->json(['status' => true, 'data' => $history]);
    }
}
