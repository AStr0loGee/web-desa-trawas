@extends('admin.layouts.app')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3">Dashboard</h1>
    <small class="text-muted">Ringkasan cepat</small>
  </div>

  <div class="row g-3">
    <div class="col-12 col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Berita</h5>
          <p class="card-text">Kelola semua artikel berita desa.</p>
          <a href="{{ url('/admin/berita') }}" class="btn btn-primary btn-sm">Buka Berita</a>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">UMKM</h5>
          <p class="card-text">Kelola data UMKM dan brosur PDF.</p>
          <a href="{{ url('/admin/umkms') }}" class="btn btn-primary btn-sm">Buka UMKM</a>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Pariwisata</h5>
          <p class="card-text">Kelola destinasi wisata desa.</p>
          <a href="{{ url('/admin/pariwisatas') }}" class="btn btn-primary btn-sm">Buka Pariwisata</a>
        </div>
      </div>
    </div>
  </div>
@endsection
