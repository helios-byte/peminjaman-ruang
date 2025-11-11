<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JadwalReguler;
use Illuminate\Http\Request;

class JadwalController extends Controller
{

    public function apiIndex(Request $request)
{
    // Jika ingin filter berdasarkan hari
    $query = \App\Models\JadwalReguler::with('ruang');

    if ($request->has('hari')) {
        $query->where('hari', $request->hari);
    }

    $jadwal = $query->get();

    return response()->json([
        'success' => true,
        'data' => $jadwal
    ]);
}

}
