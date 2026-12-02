@extends('layouts.app')
@section('title', $peminjaman->exists ? 'Ubah Peminjaman' : 'Catat Peminjaman')

@section('content')
<h3 class="mb-3">{{ $peminjaman->exists ? 'Ubah' : 'Catat' }} Peminjaman</h3>

<div class="card shadow-sm"><div class="card-body">
    <form method="POST"
          action="{{ $peminjaman->exists ? route('peminjaman.update', $peminjaman) : route('peminjaman.store') }}">
        @csrf
        @if ($peminjaman->exists) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="anggota_id">Anggota</label>
                <select id="anggota_id" name="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror">
                    <option value="">-- Pilih anggota --</option>
                    @foreach ($anggotas as $a)
                        <option value="{{ $a->id }}" @selected(old('anggota_id', $peminjaman->anggota_id) == $a->id)>
                            {{ $a->nim }} - {{ $a->nama }}</option>
                    @endforeach
                </select>
                @error('anggota_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="buku_id">Buku</label>
                <select id="buku_id" name="buku_id" @disabled($peminjaman->exists)
                        class="form-select @error('buku_id') is-invalid @enderror">
                    <option value="">-- Pilih buku --</option>
                    @foreach ($bukus as $b)
                        <option value="{{ $b->id }}" @selected(old('buku_id', $peminjaman->buku_id) == $b->id)>
                            {{ $b->judul }} (stok: {{ $b->stok }})</option>
                    @endforeach
                </select>
                @error('buku_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="tanggal_pinjam">Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                       value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam?->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_pinjam') is-invalid @enderror">
                @error('tanggal_pinjam') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="tanggal_jatuh_tempo">Tanggal Jatuh Tempo</label>
                <input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo"
                       value="{{ old('tanggal_jatuh_tempo', $peminjaman->tanggal_jatuh_tempo?->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_jatuh_tempo') is-invalid @enderror">
                @error('tanggal_jatuh_tempo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div></div>
@endsection
