<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KontakDarurat;

class KontakDaruratController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'no_hp'  => 'required|string|max:20',
            'email'  => 'required|email|max:255',
            'alamat' => 'required|string',
        ]);

        $kontak = KontakDarurat::first();

        if (!$kontak) {
            $kontak = new KontakDarurat();
        }

        $kontak->nama   = $request->nama;
        $kontak->no_hp  = $request->no_hp;
        $kontak->email  = $request->email;
        $kontak->alamat = $request->alamat;
        $kontak->save();

        return redirect()->back()->with('success', 'Kontak darurat berhasil diperbarui.');
    }
}
