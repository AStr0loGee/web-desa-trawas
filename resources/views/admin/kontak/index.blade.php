@extends('admin.layouts.app') 
@section('title', 'Kontak Desa')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Pengaturan Kontak Desa</h2>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        {{-- Kontak Utama --}}
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">Kontak Utama</div>
                <div class="card-body">
                    <form action="{{ route('kontak.utama.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Nama Admin</label>
                            <input type="text" name="nama" class="form-control" 
                                   value="{{ $kontakUtama->nama ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label>No. HP</label>
                            <input type="text" name="no_hp" class="form-control" 
                                   value="{{ $kontakUtama->no_hp ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="{{ $kontakUtama->email ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" required>{{ $kontakUtama->alamat ?? '' }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan Kontak Utama</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Kontak Darurat --}}
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-danger text-white">Kontak Darurat</div>
                <div class="card-body">
                    <form action="{{ route('kontak.darurat.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Nama Kontak Darurat</label>
                            <input type="text" name="nama" class="form-control" 
                                   value="{{ $kontakDarurat->nama ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label>No. HP</label>
                            <input type="text" name="no_hp" class="form-control" 
                                   value="{{ $kontakDarurat->no_hp ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="{{ $kontakDarurat->email ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" required>{{ $kontakDarurat->alamat ?? '' }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">Simpan Kontak Darurat</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
