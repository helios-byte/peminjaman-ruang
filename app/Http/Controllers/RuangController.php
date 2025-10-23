<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ruang;
use Illuminate\Support\Facades\Storage;

class RuangController extends Controller
{
    public function index()
    {
        $ruangs = Ruang::all();
        return view('ruang.index', compact('ruangs'));
    }

    public function create()
    {
        return view('ruang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_ruang' => 'required|unique:ruangs',
            'nama_ruang' => 'required',
            'kapasitas' => 'required|integer',
            'lokasi' => 'nullable',
            'status' => 'required',
            'foto' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('ruangs', 'public');
        }
        Ruang::create($request->except('_token'));

        return redirect()->route('ruang.index')->with('success', 'Ruangan berhasil ditambahkan');
    }

    public function edit(Ruang $ruang)
    {
        return view('ruang.edit', compact('ruang'));
    }

    public function update(Request $request, Ruang $ruang)
    {
        $request->validate([
            'kode_ruang' => 'required|unique:ruangs,kode_ruang,'.$ruang->id,
            'nama_ruang' => 'required',
            'kapasitas' => 'required|integer',
            'lokasi' => 'nullable',
            'status' => 'required',
            'foto' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($ruang->foto) {
                Storage::disk('public')->delete($ruang->foto);
            }
            $data['foto'] = $request->file('foto')->store('ruangs', 'public');
        }

        $ruang->update($data);

        return redirect()->route('ruang.index')->with('success', 'Ruangan berhasil diperbarui');
    }

    public function destroy(Ruang $ruang)
    {
        if ($ruang->foto) {
            Storage::disk('public')->delete($ruang->foto);
        }
        $ruang->delete();
        return redirect()->route('ruang.index')->with('success', 'Ruangan berhasil dihapus');
    }
}
