@extends('layouts.app')
@section('title', 'Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Buku</h3>
    <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
</div>

{{-- Form pencarian memakai method GET --}}
<form method="GET" action="{{ route('buku.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control"
               placeholder="Cari judul, penulis, atau ISBN">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-primary">Cari</button>
        @if ($cari !== '') <a href="{{ route('buku.index') }}" class="btn btn-link">Reset</a> @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>ISBN</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Tahun</th><th>Stok</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($bukus as $b)
                <tr>
                    <td>{{ $b->isbn }}</td>
                    <td>{{ $b->judul }}</td>
                    <td>{{ $b->penulis }}</td>
                    <td>{{ $b->kategori->nama }}</td>
                    <td>{{ $b->tahun_terbit }}</td>
                    <td><span class="badge {{ $b->stok > 0 ? 'bg-success' : 'bg-secondary' }}">{{ $b->stok }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('buku.edit', $b) }}" class="btn btn-sm btn-warning">Ubah</a>
                        @can('hapus-data')
                        <form action="{{ route('buku.destroy', $b) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus buku ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Data buku tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $bukus->links() }}</div>
@endsection
