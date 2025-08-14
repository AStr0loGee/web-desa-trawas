<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pariwisata;
use Illuminate\Support\Facades\Storage;

class PariwisataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pariwisatas = Pariwisata::latest()->paginate(10);
        return view('admin.pariwisata.index', compact('pariwisatas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pariwisata.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_tempat' => 'required|string|max:255',
            'lokasi'      => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only(['nama_tempat', 'lokasi', 'deskripsi']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('pariwisata', 'public');
        }

        Pariwisata::create($data);

        return redirect()->route('pariwisatas.index')->with('success', 'Pariwisata berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $pariwisata = Pariwisata::findOrFail($id);
        return view('admin.pariwisata.edit', compact('pariwisata'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_tempat' => 'required|string|max:255',
            'lokasi'      => 'required|string|max:255',
            'deskripsi'   => 'nullable|string', 
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $pariwisata = Pariwisata::findOrFail($id);
        $data = $request->only(['nama_tempat', 'lokasi', 'deskripsi']);

        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($pariwisata->gambar);
            $data['gambar'] = $request->file('gambar')->store('pariwisata', 'public');
        }
        $pariwisata->update($data);

        return redirect()->route('pariwisatas.index')->with('success', 'Pariwisata berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pariwisata = Pariwisata::findOrFail($id);
        $pariwisata->delete();

        return redirect()->route('pariwisatas.index')->with('success', 'Pariwisata berhasil dihapus.');
    }
}
