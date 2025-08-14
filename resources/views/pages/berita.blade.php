@extends('layouts.app') {{-- Gunakan layout publik --}}

@section('content')
<div class="container" style="font-family: 'Poppins', sans-serif;">
    <br>
    <br>
    <h2 class="text-center mb-4" style="font-family: 'Merriweather', serif; color: #003366; font-weight: 700;">Berita Terkini</h2>
    <hr>
    @foreach($berita as $item)
        <div class="mb-4 pb-3 bg-dark box-daftarBerita">
            <!-- @if($item->gambar)
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="Gambar Berita" style="max-width:150px;">
            @endif -->
            <h3 class="text-break fs-6">
                <a href="{{ route('berita.detail', $item->id) }}" style="font-family: 'Merriweather', serif; font-size: 1.255rem;">{{ $item->judul }}</a>
            </h3>
            <small style="color: rgb(232, 246, 255);">{{ $item->created_at->format('d M Y') }}</small>
            <p style="color: rgb(232, 246, 255);">{{ Str::limit($item->konten, 150) }}</p>
        </div>
    @endforeach

    <div>
        {{ $berita->links() }} {{-- Pagination --}}
    </div>
</div>
@endsection
