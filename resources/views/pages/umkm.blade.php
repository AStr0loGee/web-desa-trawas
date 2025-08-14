@extends('layouts.app')

@section('content')
<div class="container">
    <br>
    <br>
    <h2 class="mb-4 text-center" style="font-family: 'Merriweather', serif; color: #003366; font-weight: 700;">Daftar UMKM Desa Trawas</h2>
    <hr>

    @foreach($umkm as $item)
        <div class="mb-4 pb-3 box-umkm bg-dark">
            <h4 style="font-family: 'Merriweather', serif;">{{ $item->nama_umkm }}</h4>
            <p><strong>Nama Pemilik:</strong> {{ $item->nama_pemilik }}</p>
            <p><strong>No. Telp:</strong> {{ $item->no_telp }}</p>
            <p class="teks-alamat"><strong>Alamat:</strong> {{ $item->alamat }}</p>
        </div>
    @endforeach

    <div>
        {{ $umkm->links() }} {{-- Pagination --}}
    </div>
</div>
@endsection
