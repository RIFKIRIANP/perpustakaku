@extends('layouts.app')
@section('title', $kategori->exists ? 'Ubah Kategori' : 'Tambah Kategori')

@section('content')
<h3 class="mb-3">{{ $kategori->exists ? 'Ubah' : 'Tambah' }} Kategori</h3>

<div class="card shadow-sm"><div class="card-body">
    <form method="POST"
          action="{{ $kategori->exists ? route('kategori.update', $kategori) : route('kategori.store') }}">
        @csrf
        @if ($kategori->exists) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label" for="nama">Nama Kategori</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $kategori->nama) }}"
                   class="form-control @error('nama') is-invalid @enderror">
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3"
                      class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
