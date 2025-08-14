@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Edit Sejarah</h2>

    <form action="{{ route('admin.sejarah.update', $sejarah->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="">Judul</label>
        <input type="text" name="judul" value="{{ old('judul', $sejarah->judul) }}" class="form-control">
      </div>

      <div class="mb-3">
        <label for="">Isi</label>
        <textarea name="isi" rows="5" class="form-control">{{ old('isi', $sejarah-> isi) }}</textarea>
      </div>

      <div class="mb-3">
        <label for="">Nama narasumber</label>
        <input type="text" name="narasumber" value="{{ old('narasumber', $sejarah->narasumber) }}" class="form-control">
      </div>

      <div class="mb-3">
        <label for="">Foto Narasumber</label><br>
        @if($sejarah->narasumber_foto)
          <img src="{{ asset('uploads/sejarah/'.$sejarah->narasumber_foto) }}" width="150" class="mb-2" alt="foto narasumber">
        @endif
        <input type="file" name="narasumber_foto" class="form-control">
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
