@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Sejarah</h2>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('admin.sejarah.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label>Judul (opsional)</label>
        <input type="text" name="judul" class="form-control" value="{{ old('judul') }}">
      </div>

      <div class="mb-3">
        <label>Isi Sejarah</label>
        <textarea name="isi" rows="6" class="form-control" required>{{ old('isi') }}</textarea>
      </div>

      <div class="mb-3">
        <label>Nama Narasumber</label>
        <input type="text" name="narasumber" class="form-control" value="{{ old('narasumber') }}">
      </div>

      <div class="mb-3">
        <label>Foto Narasumber (jpg/png)</label>
        <input type="file" name="narasumber_foto" class="form-control">
      </div>

      <button class="btn btn-success">Simpan</button>
      <a href="{{ route('admin.sejarah.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
