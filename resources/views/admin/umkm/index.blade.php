@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar UMKM</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('umkms.create') }}" class="btn btn-primary mb-3">+ Tambah UMKM</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama UMKM</th>
                <th>No. Telp</th>
                <th>Alamat</th>
                <th>Nama Pemilik</th>
                <th width="150px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($umkms as $index => $umkm)
                <tr>
                    <td>{{ $index + $umkms->firstItem() }}</td>
                    <td>{{ $umkm->nama_umkm }}</td>
                    <td>{{ $umkm->no_telp }}</td>
                    <td>{{ $umkm->alamat }}</td>
                    <td>{{ $umkm->nama_pemilik }}</td>
                    <td>
                        <a href="{{ route('umkms.edit', $umkm->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('umkms.destroy', $umkm->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $umkms->links() }}
</div>
@endsection
