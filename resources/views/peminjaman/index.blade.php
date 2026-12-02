@extends('layouts.app')
@section('title', 'Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Peminjaman Buku</h3>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Catat Peminjaman</a>
</div>

<div class="btn-group mb-3">
    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary {{ $status ? '' : 'active' }}">Semua</a>
    <a href="{{ route('peminjaman.index', ['status' => 'dipinjam']) }}"
       class="btn btn-outline-secondary {{ $status === 'dipinjam' ? 'active' : '' }}">Dipinjam</a>
    <a href="{{ route('peminjaman.index', ['status' => 'dikembalikan']) }}"
       class="btn btn-outline-secondary {{ $status === 'dikembalikan' ? 'active' : '' }}">Dikembalikan</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Anggota</th><th>Buku</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Kembali</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($peminjamans as $p)
                <tr>
                    <td>{{ $p->anggota->nama }}<div class="small text-muted">{{ $p->anggota->nim }}</div></td>
                    <td>{{ $p->buku->judul }}</td>
                    <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $p->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                    <td>{{ $p->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                    <td>
                        @if ($p->status === 'dikembalikan')
                            <span class="badge bg-success">Dikembalikan</span>
                        @elseif ($p->terlambat())
                            <span class="badge bg-danger">Terlambat</span>
                        @else
                            <span class="badge bg-primary">Dipinjam</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if ($p->status === 'dipinjam')
                            <form action="{{ route('peminjaman.kembalikan', $p) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Tandai buku ini sudah dikembalikan?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success">Kembalikan</button>
                            </form>
                        @endif
                        <a href="{{ route('peminjaman.edit', $p) }}" class="btn btn-sm btn-warning">Ubah</a>
                        @can('hapus-data')
                        <form action="{{ route('peminjaman.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus data peminjaman ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Belum ada data peminjaman.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $peminjamans->links() }}</div>
@endsection
