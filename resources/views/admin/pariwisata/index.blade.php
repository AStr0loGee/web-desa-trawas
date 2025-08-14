@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Pariwisata</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('pariwisatas.create') }}" class="btn btn-primary mb-3">+ Tambah Pariwisata</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Tempat</th>
                <th>Gambar</th>
                <th>Lokasi</th>
                <th>Deskripsi</th>
                <th width="150px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pariwisatas as $index => $pariwisata)
                <tr>
                    <td>{{ $index + $pariwisatas->firstItem() }}</td>
                    <td>{{ $pariwisata->nama_tempat }}</td>
                    <td>
                        @if($pariwisata->gambar)
                            <img src="{{ asset('storage/' . $pariwisata->gambar) }}" width="100">
                        @endif
                    </td>
                    <td>{{ $pariwisata->lokasi }}</td>
                    <td>{{ Str::limit($pariwisata->deskripsi, 50) }}</td>
                    <td>
                        <a href="{{ route('pariwisatas.edit', $pariwisata->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('pariwisatas.destroy', $pariwisata->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $pariwisatas->links() }}
</div>
@endsection
