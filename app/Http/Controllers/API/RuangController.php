<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ruang;
use Illuminate\Http\Request;

class RuangController extends Controller
{
    public function index()
    {
        $ruangs = Ruang::select('id', 'nama_ruang', 'kode_ruang')->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar ruangan berhasil diambil',
            'data' => $ruangs
        ]);
    }
}
