<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class HomeController extends Controller
{
    public function index()
    {
        $berita = Berita::latest()->take(5)->get(); // ambil 5 berita terbaru
        return view('pages.home', compact('berita'));
    }
}
