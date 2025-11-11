<?php

namespace App\Http\Controllers;

use App\Models\JadwalReguler;
use App\Models\Ruang;
use Illuminate\Http\Request;

class JadwalRegulerController extends Controller
{
   public function index(Request $request)
{
    $query = JadwalReguler::with('ruang')->latest();

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where('hari', 'LIKE', '%' . $search . '%')
              ->orWhere('kegiatan', 'LIKE', '%' . $search . '%')
              ->orWhereHas('ruang', function ($q) use ($search) {
                  $q->where('nama_ruang', 'LIKE', '%' . $search . '%');
              });
    }

    $jadwals = $query->paginate(10)->withQueryString();

    if (auth()->user()->role === 'admin') {
        return view('jadwal_reguler.index', compact('jadwals'));
    }

    return view('petugas.jadwal.index', compact('jadwals'));
}

public function jadwalPeminjam()
{
    $jadwalReguler = \App\Models\JadwalReguler::with('ruang')->get();
    return view('peminjam.jadwal_reguler', compact('jadwalReguler'));
}

    public function create()
    {
        $ruangs = Ruang::all();
        
        // Return different views based on user role
        if (auth()->user()->role === 'admin') {
            return view('jadwal_reguler.create', compact('ruangs'));
        }
        
        return view('petugas.jadwal.create', compact('ruangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ruang_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kegiatan' => 'required',
        ]);

        JadwalReguler::create($request->all());

        $redirectRoute = auth()->user()->role === 'admin' 
            ? 'jadwal_reguler.index' 
            : 'petugas.jadwal.index';

        return redirect()->route($redirectRoute)
                        ->with('success', 'Jadwal reguler berhasil ditambahkan');
    }
    public function edit($id)
    {
        $jadwal = JadwalReguler::findOrFail($id);
        $ruangs = Ruang::all();
        
        if (auth()->user()->role === 'admin') {
            return view('jadwal_reguler.edit', compact('jadwal', 'ruangs'));
        }
        
        return view('petugas.jadwal.edit', compact('jadwal', 'ruangs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ruang_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kegiatan' => 'required',
        ]);

        $jadwal = JadwalReguler::findOrFail($id);
        $jadwal->update($request->all());

        $redirectRoute = auth()->user()->role === 'admin' 
            ? 'jadwal_reguler.index' 
            : 'petugas.jadwal.index';

        return redirect()->route($redirectRoute)
                        ->with('success', 'Jadwal berhasil diupdate');
    }

    public function destroy($id)
    {
        $jadwal = JadwalReguler::findOrFail($id);
        $jadwal->delete();

        $redirectRoute = auth()->user()->role === 'admin' 
            ? 'jadwal_reguler.index' 
            : 'petugas.jadwal.index';

        return redirect()->route($redirectRoute)
                        ->with('success', 'Jadwal berhasil dihapus');
    }
    public function searchJadwal(Request $request)
{
    $keyword = $request->input('q');

    $jadwals = JadwalReguler::where('hari', 'like', "%$keyword%")
        ->orWhereHas('ruang', function ($query) use ($keyword) {
            $query->where('nama_ruang', 'like', "%$keyword%");
        })
        ->orWhere('kegiatan', 'like', "%$keyword%")
        ->get();

    return view('peminjam.jadwal_reguler', compact('jadwals'));
}

}
