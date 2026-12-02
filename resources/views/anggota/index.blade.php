@extends('layouts.app')
@section('title', 'Anggota')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Anggota</h3>
    <a href="{{ route('anggota.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
</div>

<form method="GET" action="{{ route('anggota.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama atau NIM">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-primary">Cari</button>
        @if ($cari !== '') <a href="{{ route('anggota.index') }}" class="btn btn-link">Reset</a> @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>NIM</th><th>Nama</th><th>Email</th><th>Jurusan</th><th>Angkatan</th><th>Pinjaman</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($anggotas as $a)
                <tr>
                    <td>{{ $a->nim }}</td>
                    <td>{{ $a->nama }}</td>
                    <td>{{ $a->email }}</td>
                    <td>{{ $a->jurusan }}</td>
                    <td>{{ $a->angkatan }}</td>
                    <td>{{ $a->peminjamans_count }}</td>
                    <td class="text-end">
                        <a href="{{ route('anggota.edit', $a) }}" class="btn btn-sm btn-warning">Ubah</a>
                        @can('hapus-data')
                        <form action="{{ route('anggota.destroy', $a) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus anggota ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Data anggota tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $anggotas->links() }}</div>
@endsection
