@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $berita->judul }}</h2>
    <small>{{ $berita->created_at->format('d M Y') }}</small>
    <hr>
    @if($berita->gambar)
        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Gambar Berita" style="max-width:400px;">
    @endif
    <p>{!! nl2br(e($berita->konten)) !!}</p>

    <a href="{{ route('berita') }}">← Kembali ke Berita</a>
</div>
@endsection
