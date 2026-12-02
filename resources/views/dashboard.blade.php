@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h3 class="mb-4">Dashboard</h3>

<div class="row g-3 mb-4">
    {{-- foreach pada array asosiatif: key => value (materi Array) --}}
    @foreach ($statistik as $label => $jumlah)
        <div class="col-6 col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <div class="display-6 fw-bold text-primary">{{ $jumlah }}</div>
                    <div class="text-muted">{{ $label }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if ($terlambat > 0)
    <div class="alert alert-warning">
        Ada <strong>{{ $terlambat }}</strong> peminjaman yang melewati jatuh tempo.
        <a href="{{ route('peminjaman.index', ['status' => 'dipinjam']) }}">Lihat daftar</a>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">5 Peminjaman Terbaru</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse ($terbaru as $p)
                <tr>
                    <td>{{ $p->anggota->nama }}</td>
                    <td>{{ $p->buku->judul }}</td>
                    <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>
                        @if ($p->status === 'dikembalikan')
                            <span class="badge bg-success">Dikembalikan</span>
                        @elseif ($p->terlambat())
                            <span class="badge bg-danger">Terlambat</span>
                        @else
                            <span class="badge bg-primary">Dipinjam</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada peminjaman.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
