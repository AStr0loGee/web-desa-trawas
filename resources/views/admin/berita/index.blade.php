@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Daftar Berita</h2>
    <a href="{{ route('berita.create') }}" class="btn btn-primary mb-3">+ Tambah Berita</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Konten</th>
                <th>Tanggal</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($beritas as $berita)
                <tr>
                    <td>{{ $berita->judul }}</td>
                    <td>{{ $berita->konten }}</td>
                    <td>{{ $berita->tanggal }}</td>
                    <td>
                        @if($berita->gambar)
                            <img src="{{ asset('storage/' . $berita->gambar) }}" width="100">
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('berita.edit', $berita->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('berita.destroy', $berita->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada berita</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $beritas->links() }}
</div>
@endsection
