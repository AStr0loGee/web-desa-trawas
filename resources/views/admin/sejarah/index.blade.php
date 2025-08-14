@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Sejarah Desa</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-3">
        <h3>{{ $sejarah->judul ?: 'Belum ada Judul' }}</h3>
        <p>{{ $sejarah->isi ?: 'Belum ada Isi'}}</p>
        <p><strong>Narasumber:</strong> {{ $sejarah->narasumber ?: 'Belum ada' }}</p>

        @if($sejarah->narasumber_foto)
            <img src="{{ asset('uploads/sejarah/'.$sejarah->narasumber_foto) }}" alt="foto narasumber" width="200">
        @endif

        <a href="{{ route('admin.sejarah.edit', $sejarah->id) }}" class="btn btn-warning mt-3">Edit</a>
    </div>
</div>
@endsection
