<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ruang;
use Illuminate\Support\Facades\Storage;

class RuangController extends Controller
{
    public function index(Request $request)
    {
        $query = Ruang::latest();

        // Feature Search
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where('kode_ruang', 'LIKE', '%'.$search.'%')
                  ->orWhere('nama_ruang', 'LIKE', '%'.$search.'%')
                  ->orWhere('lokasi', 'LIKE', '%'.$search.'%');
        }

        $ruangs = $query->paginate(10)->withQueryString();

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
        ]);

        $data = $request->all();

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
        ]);

        $data = $request->all();

        $ruang->update($data);

        return redirect()->route('ruang.index')->with('success', 'Ruangan berhasil diperbarui');
    }


    public function destroy(Ruang $ruang)
    {
        $ruang->delete();
        return redirect()->route('ruang.index')->with('success', 'Ruangan berhasil dihapus');
    }
}
