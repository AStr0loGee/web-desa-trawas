<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KontakUtama;
use App\Models\KontakDarurat;

class KontakUtamaController extends Controller
{
    public function index()
    {
        $kontakUtama = KontakUtama::first();
        $kontakDarurat = KontakDarurat::first();

        return view('admin.kontak.index', compact('kontakUtama', 'kontakDarurat'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'no_hp'  => 'required|string|max:20',
            'email'  => 'required|email|max:255',
            'alamat' => 'required|string',
        ]);

        $kontak = KontakUtama::first();

        if (!$kontak) {
            $kontak = new KontakUtama();
        }

        $kontak->nama   = $request->nama;
        $kontak->no_hp  = $request->no_hp;
        $kontak->email  = $request->email;
        $kontak->alamat = $request->alamat;
        $kontak->save();

        return redirect()->back()->with('success', 'Kontak utama berhasil diperbarui.');
    }
}
