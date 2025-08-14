@extends('layouts.app')

@section('content')
<div class="container py-5" style="font-family: 'Merriweather', serif;">

    {{-- Struktur Perangkat Desa --}}
    <br>
    <div class="mb-5">
        <h2 class="text-center" style="font-weight: 700; color: #003366;">{{ $struktur->judul ?? 'Struktur Perangkat Desa' }}</h2>
        <br>
        <br>
        <div class="text-center mt-3">
            @if($struktur && $struktur->gambar)
                <img src="{{ asset('storage/' . $struktur->gambar) }}" 
                     alt="Struktur Perangkat Desa" 
                     class="img-fluid mx-auto d-block" 
                     style="max-width:100%; height: auto; border-radius: 14px;">
            @else
                <p>Gambar struktur belum tersedia</p>
            @endif
        </div>
    </div>

    <hr>

    <!-- Demografi Desa -->
    <div class="mt-5">
        <h2 class="text-center" style="color: #003366; font-weight: 700;">{{ $demografi->judul ?? 'Demografi Desa' }}</h2>
        <div class="table-responsive mt-3" style="font-family: 'Poppins', sans-serif;">
            <table class="table table-bordered table-striped">
                <tbody class="tulisan-bold">
                    <tr>
                        <th>Luas Wilayah</th>
                        <td>{{ $demografi->luas_wilayah ?? '-' }} km²</td>
                    </tr>
                    <tr>
                        <th>Jumlah KK</th>
                        <td>{{ $demografi->jumlah_kk ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Penduduk</th>
                        <td>{{ $demografi->jumlah_penduduk ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Laki-laki</th>
                        <td>{{ $demografi->jumlah_laki ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Perempuan</th>
                        <td>{{ $demografi->jumlah_perempuan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kelompok Umur</th>
                        <td>{{ $demografi->kelompok_umur ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Total Dusun</th>
                        <td>{{ $demografi->total_dusun ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Total RW</th>
                        <td>{{ $demografi->total_rw ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Total RT</th>
                        <td>{{ $demografi->total_rt ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <hr><br>

    <div class="mb-5">
        <h2 class="text-center" style="color: #003366; font-weight: 700;">{{ $brosur->judul_brosur ?? 'Brosur Desa' }}</h2>
        <div class="text-center mt-3">
            @if($brosur && $brosur->gambar)
                <img src="{{ asset('storage/' . $brosur->gambar) }}" 
                     alt="Brosur Desa" 
                     class="img-fluid mx-auto d-block" 
                     style="max-width:100%; height: auto; border-radius: 12px;">
            @else
                <p>Gambar struktur belum tersedia</p>
            @endif
            <a href="#" style="font-family: 'Poppins', sans-serif;">Download Brosur</a>
        </div>
    </div>

</div>
@endsection
