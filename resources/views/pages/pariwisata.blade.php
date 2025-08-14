@extends('layouts.app')

@section('content')
<div class="container py-5">

    <h2 class="text-center mb-4" style="font-family: 'Merriweather', serif; font-weight: 700; color: #003366;">Pariwisata Desa Trawas</h2>
    <hr>

    <div class="row">
        @forelse ($pariwisata as $item)
            <div class="col-md-4 mb-4" >
                <div class="card h-100 shadow-sm bg-dark" style="border-radius: 1rem;">
                  <div class="card-body d-flex flex-column" style="color: rgb(232, 246, 255);">
                    <h5 class="card-title text-center" style="font-family: 'Merriweather', serif;">{{ $item->nama_tempat }}</h5>
                  </div>
                  @if($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->nama_tempat }}" style="height: 200px; object-fit: cover;">
                  @else
                    <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="No image">
                  @endif
                  <div class="card-body d-flex flex-column" style="font-family: 'Poppins', sans-serif; color: rgb(232, 246, 255);">
                    <p class="text-center"><i class="bi bi-geo-alt-fill"></i> {{ $item->lokasi }}</p>
                    <p class="card-text" style="text-align: justify;">{{ $item->deskripsi }}</p>
                  </div>
                </div>
            </div>
        @empty
            <p class="text-center">Belum ada data pariwisata.</p>
        @endforelse
    </div>

</div>
@endsection
