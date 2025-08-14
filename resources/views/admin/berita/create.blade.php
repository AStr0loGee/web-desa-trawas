@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Berita</h2>
    <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Isi Berita</label>
            <textarea name="konten" rows="5" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control">
            <p style="font-size: 0.8rem;">Upload gambar dengan rasio 16:9 (landscape) atau 4:3 (potrait) agar tidak terpotong pada slide card UI</p>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('berita.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
