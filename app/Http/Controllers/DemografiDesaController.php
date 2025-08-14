<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DemografiDesa;
use App\Models\StrukturPerangkatDesa;
use App\Models\BrosurDesa;


class DemografiDesaController extends Controller
{
    public function index()
    {
        $brosur = BrosurDesa::first();
        $demografi = DemografiDesa::first();
        $struktur = StrukturPerangkatDesa::first();

        return view('admin.profil.profil', compact('demografi', 'struktur', 'brosur'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'luas_wilayah' => 'nullable|numeric',
            'jumlah_kk' => 'nullable|integer',
            'jumlah_penduduk' => 'nullable|integer',
            'jumlah_laki' => 'nullable|integer',
            'jumlah_perempuan' => 'nullable|integer',
            'kelompok_umur' => 'nullable|string',
            'total_dusun' => 'nullable|integer',
            'total_rt' => 'nullable|integer',
            'total_rw' => 'nullable|integer',
        ]);

        $demografi = DemografiDesa::firstOrCreate(['id' => 1]);
        $demografi->update($request->all());

        return redirect()->back()->with('success', 'Data demografi berhasil diperbarui.');
    }
}
