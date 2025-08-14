<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Sejarah;

class SejarahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //mengambil data pertama
        $sejarah = Sejarah::first();

        //kalau datanya belum ada, kita buat data kosong (untuk di edit nantinya)
        if (!$sejarah) {
            $sejarah = Sejarah::create([
                'judul' => '',
                'isi' => '',
                'narasumber' => '',
                'narasumber_foto' => '',
            ]);
        }

        return view('admin.sejarah.index', compact('sejarah'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $sejarah = Sejarah::findOrFail($id);
        return view('admin.sejarah.edit', compact('sejarah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'nullable|string|max:255',
            'isi' => 'required|string',
            'narasumber' => 'nullable|string|max:255',
            'narasumber_foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $sejarah = Sejarah::findOrFail($id);

        //update data isi teks
        $sejarah->judul = $request->judul;
        $sejarah->isi = $request->isi;
        $sejarah->narasumber = $request->narasumber;

        //update data foto (jika ada)
        if ($request->hasFile('narasumber_foto')) {
            $fotoName = time().'.'.$request->narasumber_foto->extension();
            $request->narasumber_foto->move(public_path('uploads/sejarah'), $fotoName);
            $sejarah->narasumber_foto = $fotoName;
        }

        $sejarah->save();

        return redirect()->route('admin.sejarah.index')->with('success', 'Data sejarah berhasil diperbarui.');
    }
}
