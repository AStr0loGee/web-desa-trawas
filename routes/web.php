<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\PariwisataController;
use App\Http\Controllers\SejarahController;
use App\Http\Controllers\KontakUtamaController;
use App\Http\Controllers\KontakDaruratController;
use App\Http\Controllers\DemografiDesaController;
use App\Http\Controllers\StrukturPerangkatDesaController;
use App\Http\Controllers\BrosurDesaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\HomeController;



//Route untuk Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('sejarah', SejarahController::class)->except(['create', 'store', 'destroy']);
});

Route::prefix('admin')->group(function () {
    Route::resource('berita', BeritaController::class);
    Route::resource('umkms', UmkmController::class);
    Route::resource('pariwisatas', PariwisataController::class);
});

// Kontak Utama
Route::get('/admin/kontak/utama', [KontakUtamaController::class, 'index'])->name('kontak.utama.index');
Route::post('/admin/kontak/utama/update', [KontakUtamaController::class, 'update'])->name('kontak.utama.update');

// Kontak Darurat
Route::post('/admin/kontak/darurat/update', [KontakDaruratController::class, 'update'])->name('kontak.darurat.update');

//profil admin route
Route::get('/admin/profil/', [DemografiDesaController::class, 'index'])->name('profil.index');
Route::put('/admin/profil/demografi', [DemografiDesaController::class, 'update'])->name('demografi.update');
Route::put('/admin/profil/struktur', [StrukturPerangkatDesaController::class, 'update'])->name('struktur.update');
Route::put('/admin/profil/brosur', [BrosurDesaController::class, 'update'])->name('brosur.update');

//Halaman Login Dashboard Admin 
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//Dashboard admin (protected)
Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    });
});


//Pages route client
Route::get('/berita', [PublicController::class, 'berita'])->name('berita');
Route::get('/berita/{id}', [PublicController::class, 'detailBerita'])->name('berita.detail');
Route::get('/sejarah', [PublicController::class, 'sejarah'])->name('sejarah');
Route::get('/umkm', [PublicController::class, 'umkm'])->name('umkm');
Route::get('/pariwisata', [PublicController::class, 'pariwisata'])->name('pariwisata');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');
Route::get('/profil', [PublicController::class, 'profil'])->name('profil');


// Route::get('/', function () {
//     return view('pages.home');
// });

Route::get('/', [HomeController::class, 'index'])->name('home');
