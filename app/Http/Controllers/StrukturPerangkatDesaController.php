<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StrukturPerangkatDesa;
use Illuminate\Support\Facades\Storage;

class StrukturPerangkatDesaController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $struktur = StrukturPerangkatDesa::firstOrCreate(['id' => 1]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($struktur->gambar && Storage::exists('public/' . $struktur->gambar)) {
                Storage::delete('public/' . $struktur->gambar);
            }

            // Simpan gambar baru
            $path = $request->file('gambar')->store('struktur', 'public');
            $struktur->gambar = $path;
        }

        $struktur->save();

        return redirect()->back()->with('success', 'Foto struktur perangkat desa berhasil diperbarui.');
    }
}
