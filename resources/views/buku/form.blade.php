@extends('layouts.app')
@section('title', $buku->exists ? 'Ubah Buku' : 'Tambah Buku')

@section('content')
<h3 class="mb-3">{{ $buku->exists ? 'Ubah' : 'Tambah' }} Buku</h3>

<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ $buku->exists ? route('buku.update', $buku) : route('buku.store') }}">
        @csrf
        @if ($buku->exists) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="kategori_id">Kategori</label>
                <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
                    <option value="">-- Pilih kategori --</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k->id }}" @selected(old('kategori_id', $buku->kategori_id) == $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
                @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $buku->isbn) }}"
                       class="form-control @error('isbn') is-invalid @enderror">
                @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="judul">Judul</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}"
                       class="form-control @error('judul') is-invalid @enderror">
                @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="penulis">Penulis</label>
                <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis) }}"
                       class="form-control @error('penulis') is-invalid @enderror">
                @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="penerbit">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}"
                       class="form-control @error('penerbit') is-invalid @enderror">
                @error('penerbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="tahun_terbit">Tahun Terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                       class="form-control @error('tahun_terbit') is-invalid @enderror">
                @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="stok">Stok</label>
                <input type="number" id="stok" name="stok" value="{{ old('stok', $buku->stok ?? 0) }}"
                       class="form-control @error('stok') is-invalid @enderror">
                @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div></div>
@endsection
