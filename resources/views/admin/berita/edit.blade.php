@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Berita</h2>
    <form action="{{ route('berita.update', $beritum->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ $beritum->judul }}" required>
        </div>

        <div class="mb-3">
            <label>Isi Berita</label>
            <textarea name="konten" rows="5" class="form-control" required>{{ $beritum->konten }}</textarea>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $beritum->tanggal }}" required>
        </div>

        <div class="mb-3">
            <label>Gambar</label><br>
            @if($beritum->gambar)
                <img src="{{ asset('storage/' . $beritum->gambar) }}" width="100" class="mb-2">
            @endif
            <input type="file" name="gambar" class="form-control">
            <p style="font-size: 0.8rem;">Upload gambar dengan rasio 16:9 (landscape) atau 4:3 (potrait) agar tidak terpotong pada slide card UI</p>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('berita.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
