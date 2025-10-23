<?php

namespace App\Http\Controllers;

use App\Models\JadwalReguler;
use App\Models\Ruang;
use Illuminate\Http\Request;

class JadwalRegulerController extends Controller
{
    public function index()
    {
        $jadwals = JadwalReguler::with('ruang')->get();
        
        // Return different views based on user role
        if (auth()->user()->role === 'admin') {
            return view('jadwal_reguler.index', compact('jadwals'));
        }
        
        return view('petugas.jadwal.index', compact('jadwals'));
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

}
