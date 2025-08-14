<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\BrosurDesa;
use App\Models\DemografiDesa;
use App\Models\KontakDarurat;
use App\Models\KontakUtama;
use App\Models\Pariwisata;
use App\Models\Profil;
use App\Models\Sejarah;
use App\Models\StrukturPerangkatDesa;
use App\Models\Umkm;

class PublicController extends Controller
{
    public function berita(){
        $berita = Berita::latest()->paginate(5);
        return view('pages.berita', compact('berita'));
    }

    public function detailBerita($id){
        $berita = Berita::findOrFail($id);
        return view('pages.berita.detail1', compact('berita'));
    }

    public function sejarah(){
        $sejarah = Sejarah::first();
        return view('pages.sejarah', compact('sejarah'));
    }

    public function umkm(){
        $umkm = Umkm::latest()->paginate(10);
        return view('pages.umkm', compact('umkm'));
    }

    public function pariwisata(){
        $pariwisata = Pariwisata::all();
        return view('pages.pariwisata', compact('pariwisata'));
    }

    public function kontak(){
        $kontakUtama = KontakUtama::first();
        $kontakDarurat = KontakDarurat::first();
        return view('pages.kontak', compact('kontakUtama', 'kontakDarurat'));
    }

    public function profil(){
        $demografi = DemografiDesa::first();
        $struktur = StrukturPerangkatDesa::first();
        $brosur = BrosurDesa::first();
        return view('pages.profil', compact('demografi', 'struktur', 'brosur'));
    }
}
