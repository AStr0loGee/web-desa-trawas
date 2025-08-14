@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        {{-- Form Demografi Desa --}}
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Data Demografi Desa</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('demografi.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label>Luas Wilayah (km²)</label>
                            <input type="number" step="0.01" name="luas_wilayah" class="form-control" 
                                value="{{ $demografi->luas_wilayah ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label>Jumlah Kartu Keluarga</label>
                            <input type="number" name="jumlah_kk" class="form-control" 
                                value="{{ $demografi->jumlah_kk ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label>Jumlah Penduduk</label>
                            <input type="number" name="jumlah_penduduk" class="form-control" 
                                value="{{ $demografi->jumlah_penduduk ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label>Jumlah Laki-laki</label>
                            <input type="number" name="jumlah_laki" class="form-control" 
                                value="{{ $demografi->jumlah_laki ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label>Jumlah Perempuan</label>
                            <input type="number" name="jumlah_perempuan" class="form-control" 
                                value="{{ $demografi->jumlah_perempuan ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label>Kelompok Umur</label>
                            <input type="text" name="kelompok_umur" class="form-control" 
                                value="{{ $demografi->kelompok_umur ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label>Total Dusun</label>
                            <input type="number" name="total_dusun" class="form-control" 
                                value="{{ $demografi->total_dusun ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label>Total RT</label>
                            <input type="number" name="total_rt" class="form-control" 
                                value="{{ $demografi->total_rt ?? '' }}">
                        </div>

                        <div class="mb-3">
                            <label>Total RW</label>
                            <input type="number" name="total_rw" class="form-control" 
                                value="{{ $demografi->total_rw ?? '' }}">
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Form Struktur Perangkat Desa --}}
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Struktur Perangkat Desa</h5>
                </div>
                <div class="card-body">
                    @if($struktur && $struktur->gambar)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $struktur->gambar) }}" alt="Struktur Desa" class="img-fluid">
                        </div>
                    @endif

                    <form action="{{ route('struktur.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label>Upload Foto Struktur Desa</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Form Brosur Desa --}}
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Brosur Desa</h5>
                </div>
                <div class="card-body">
                    @if($brosur && $brosur->gambar)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $brosur->gambar) }}" alt="Brosur Desa" class="img-fluid">
                        </div>
                    @endif

                    <form action="{{ route('brosur.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label>Upload Foto Brosur Desa</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
