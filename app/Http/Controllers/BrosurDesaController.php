<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BrosurDesa;
use Illuminate\Support\Facades\Storage;

class BrosurDesaController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $brosur = BrosurDesa::firstOrCreate(['id' => 1]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($brosur->gambar && Storage::exists('public/' . $brosur->gambar)) {
                Storage::delete('public/' . $brosur->gambar);
            }

            // Simpan gambar baru
            $path = $request->file('gambar')->store('brosur', 'public');
            $brosur->gambar = $path;
        }

        $brosur->save();

        return redirect()->back()->with('success', 'Foto Brosur desa berhasil diperbarui.');
    }
}
