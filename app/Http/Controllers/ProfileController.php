<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        return view('profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'new_password' => 'nullable|min:6|confirmed',
        ]);

        $changes = false;

        // Cek apakah nama berubah
        if ($validated['name'] !== $user->name) {
            $user->name = $validated['name'];
            $changes = true;
        }

        // Cek apakah password diisi (dan ubah kalau iya)
        if (!empty($validated['new_password'])) {
            $user->password = Hash::make($validated['new_password']);
            $changes = true;
        }

        // Jika tidak ada perubahan sama sekali
        if (!$changes) {
            return back()->with('info', 'Anda tidak mengubah apapun.');
        }

        $user->save();

        // Redirect ke dashboard sesuai role
        $redirectRoute = match ($user->role) {
            'admin' => 'admin.dashboard',
            'petugas' => 'petugas.dashboard',
            default => 'peminjam.dashboard',
        };

        return redirect()->route($redirectRoute)->with('success', 'Profil berhasil diperbarui!');
    }
}
